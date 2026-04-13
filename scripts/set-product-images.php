<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Helpers.php';
require_once __DIR__ . '/../src/Database.php';

use App\Database;

loadEnv(__DIR__ . '/../.env');

$dbConfig = require __DIR__ . '/../config/database.php';
$database = new Database($dbConfig);
$pdo = $database->pdo();

function argValue(string $name, ?string $default = null): ?string
{
    global $argv;
    foreach ($argv as $arg) {
        if (str_starts_with($arg, $name . '=')) {
            return substr($arg, strlen($name) + 1);
        }
    }
    return $default;
}

function toSlug(string $value): string
{
    $value = mb_strtolower($value);
    $value = preg_replace('/[^a-z0-9]+/u', '-', $value) ?? '';
    $value = trim($value, '-');
    return $value !== '' ? $value : 'product';
}

$baseUrl = (string) argValue('--base', '/assets/products');
$ext = strtolower((string) argValue('--ext', 'jpg'));
if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
    fwrite(STDERR, "Unsupported --ext={$ext}\n");
    exit(1);
}

$stmt = $pdo->query('SELECT id, name FROM products ORDER BY id');
$products = $stmt->fetchAll();

if (!$products) {
    fwrite(STDERR, "No products found.\n");
    exit(1);
}

$updated = 0;
$missingFiles = 0;

$updateStmt = $pdo->prepare('UPDATE products SET image_url = :image_url WHERE id = :id');

foreach ($products as $p) {
    $id = (int) ($p['id'] ?? 0);
    $name = (string) ($p['name'] ?? '');
    $slug = toSlug($name);
    $imageUrl = rtrim($baseUrl, '/') . "/{$slug}.{$ext}";
    $filePath = __DIR__ . "/../public{$imageUrl}";

    if (!is_file($filePath)) {
        $missingFiles++;
        continue;
    }

    $updateStmt->execute(['id' => $id, 'image_url' => $imageUrl]);
    $updated++;
}

fwrite(STDOUT, "Updated {$updated} products. Missing image files for {$missingFiles} products.\n");

