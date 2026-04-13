<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Helpers.php';
require_once __DIR__ . '/../src/Database.php';

use App\Database;

loadEnv(__DIR__ . '/../.env');

$dbConfig = require __DIR__ . '/../config/database.php';
$database = new Database($dbConfig);
$pdo = $database->pdo();

$stmt = $pdo->query('SELECT id, name, image_url FROM products ORDER BY id');
$rows = $stmt->fetchAll();

if (!$rows) {
    fwrite(STDOUT, "No products in DB.\n");
    exit(0);
}

$missing = 0;
$ok = 0;

foreach ($rows as $r) {
    $id = (int) ($r['id'] ?? 0);
    $name = (string) ($r['name'] ?? '');
    $url = trim((string) ($r['image_url'] ?? ''));
    if ($url === '') {
        $url = '(empty)';
    }

    $file = null;
    $exists = null;
    if (str_starts_with($url, '/')) {
        $file = realpath(__DIR__ . '/../public' . $url) ?: (__DIR__ . '/../public' . $url);
        $exists = is_file($file) ? 'YES' : 'NO';
    }

    $line = "#{$id}\t{$name}\t{$url}";
    if ($file !== null) {
        $line .= "\tfile={$exists}";
    }
    $line .= "\n";
    fwrite(STDOUT, $line);

    if ($exists === 'YES') {
        $ok++;
    } elseif ($exists === 'NO') {
        $missing++;
    }
}

fwrite(STDOUT, "\nSummary: OK={$ok}, missing_files={$missing}\n");

