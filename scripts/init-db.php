<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Helpers.php';

loadEnv(__DIR__ . '/../.env');

$host = (string) env('DB_HOST', '127.0.0.1');
$port = (int) env('DB_PORT', 3306);
$dbName = (string) env('DB_NAME', 'ecommerce_app');
$user = (string) env('DB_USER', 'root');
$pass = (string) env('DB_PASS', '');

$schemaPath = __DIR__ . '/../database/schema.sql';
if (!file_exists($schemaPath)) {
    fwrite(STDERR, "schema.sql not found at: {$schemaPath}\n");
    exit(1);
}

$sql = file_get_contents($schemaPath);
if ($sql === false || trim($sql) === '') {
    fwrite(STDERR, "schema.sql is empty or unreadable.\n");
    exit(1);
}

// Make schema.sql portable: use the DB from .env instead of a hard-coded name.
// We strip/ignore any CREATE DATABASE/USE in the file and prepend our own.
$sqlBodyLines = preg_split("/\r\n|\n|\r/", $sql) ?: [];
$filtered = [];
foreach ($sqlBodyLines as $line) {
    $trim = ltrim($line);
    // Drop CREATE DATABASE / USE statements from the schema so we can control the target DB.
    if (preg_match('/^CREATE\s+DATABASE\b/i', $trim) === 1) {
        continue;
    }
    if (preg_match('/^USE\s+`?[a-zA-Z0-9_]+`?\s*;?\s*$/i', $trim) === 1) {
        continue;
    }
    $filtered[] = $line;
}

$dbNameSafe = preg_replace('/[^a-zA-Z0-9_]/', '', $dbName);
if ($dbNameSafe === '') {
    fwrite(STDERR, "Invalid DB_NAME in .env\n");
    exit(1);
}

$sql = "CREATE DATABASE IF NOT EXISTS `{$dbNameSafe}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\n"
     . "USE `{$dbNameSafe}`;\n"
     . implode("\n", $filtered);

// Connect without a database first (schema.sql contains CREATE DATABASE / USE ...)
$dsn = sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $host, $port);

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_MULTI_STATEMENTS => false,
    ]);
} catch (Throwable $e) {
    fwrite(STDERR, "DB connection failed: {$e->getMessage()}\n");
    exit(1);
}

// Execute statements safely by splitting on ';' at end-of-statement line.
$lines = preg_split("/\r\n|\n|\r/", $sql) ?: [];
$statement = '';
$ran = 0;

foreach ($lines as $line) {
    $trim = trim($line);
    if ($trim === '' || str_starts_with($trim, '--') || str_starts_with($trim, '#')) {
        continue;
    }

    $statement .= $line . "\n";

    if (preg_match('/;\s*$/', $trim) === 1) {
        $stmtSql = trim($statement);
        $statement = '';

        if ($stmtSql !== '') {
            $pdo->exec($stmtSql);
            $ran++;
        }
    }
}

// Last statement without trailing semicolon (rare, but handle it).
$tail = trim($statement);
if ($tail !== '') {
    $pdo->exec($tail);
    $ran++;
}

fwrite(STDOUT, "DB initialized/seeded. Executed {$ran} statements.\n");

