<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Helpers.php';
require_once __DIR__ . '/../src/Database.php';

use App\Database;

loadEnv(__DIR__ . '/../.env');

$dbConfig = require __DIR__ . '/../config/database.php';
$database = new Database($dbConfig);
$pdo = $database->pdo();

function toSlug(string $value): string
{
    $value = mb_strtolower($value);
    $value = preg_replace('/[^a-z0-9]+/u', '-', $value) ?? '';
    $value = trim($value, '-');
    return $value !== '' ? $value : 'product';
}

$stmt = $pdo->query('SELECT id, name FROM products ORDER BY id');
while ($row = $stmt->fetch()) {
    $id = (int) ($row['id'] ?? 0);
    $name = (string) ($row['name'] ?? '');
    $slug = toSlug($name);
    // TSV output: id, name, slug
    echo $id . "\t" . $name . "\t" . $slug . "\n";
}

