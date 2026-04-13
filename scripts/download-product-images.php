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

$size = (int) argValue('--size', '900');
$ext = strtolower((string) argValue('--ext', 'jpg'));
$provider = strtolower((string) argValue('--provider', 'picsum'));
$verbose = ((string) argValue('--verbose', '0')) === '1';
$retries = max(0, (int) argValue('--retries', '2'));
$outDir = __DIR__ . '/../public/assets/products';

if (!is_dir($outDir)) {
    mkdir($outDir, 0775, true);
}

if (!in_array($ext, ['jpg', 'jpeg'], true)) {
    fwrite(STDERR, "Only jpg/jpeg supported for downloader. Got --ext={$ext}\n");
    exit(1);
}

$stmt = $pdo->query('SELECT id, name FROM products ORDER BY id');
$products = $stmt->fetchAll();

if (!$products) {
    fwrite(STDERR, "No products found.\n");
    exit(1);
}

if (!function_exists('curl_init')) {
    fwrite(STDERR, "PHP cURL extension is required to download images.\n");
    exit(1);
}

function downloadToFile(string $url, string $destPath): bool
{
    $fp = fopen($destPath, 'wb');
    if ($fp === false) {
        return false;
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_FILE => $fp,
        CURLOPT_FAILONERROR => false,
        CURLOPT_USERAGENT => 'SimpleStore/1.0',
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        // Some hosts/proxies reset HTTP/2; forcing 1.1 is often more reliable on Windows.
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    ]);

    $ok = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $errno = curl_errno($ch);
    $error = curl_error($ch);
    $effectiveUrl = (string) curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    curl_close($ch);
    fclose($fp);

    if (!$ok || $status < 200 || $status >= 300) {
        @unlink($destPath);
        // Attach debug sidecar for quick diagnosis.
        @file_put_contents($destPath . '.error.txt', json_encode([
            'url' => $url,
            'effective_url' => $effectiveUrl,
            'http_status' => $status,
            'curl_errno' => $errno,
            'curl_error' => $error,
        ], JSON_PRETTY_PRINT));
        return false;
    }

    return true;
}

function buildImageUrl(string $provider, int $size, string $name): string
{
    // Goal is "real-looking" photos without API keys.
    // Providers:
    // - loremflickr: often works in restricted environments
    // - unsplash: can rate-limit/block some networks
    $query = $name . ' product photo isolated on white background';

    $seed = rawurlencode(toSlug($name));

    return match ($provider) {
        // Random real photos, very reliable, no API key.
        'picsum' => "https://picsum.photos/seed/{$seed}/{$size}/{$size}.jpg",
        'unsplash' => 'https://source.unsplash.com/featured/' . $size . 'x' . $size . '?' . rawurlencode($query),
        // Often blocked/rate-limited; kept as optional.
        'loremflickr' => 'https://loremflickr.com/' . $size . '/' . $size . '/' . rawurlencode($name) . '?lock=' . random_int(1, 1_000_000),
        default => "https://picsum.photos/seed/{$seed}/{$size}/{$size}.jpg",
    };
}

$downloaded = 0;
$failed = 0;

foreach ($products as $p) {
    $id = (int) ($p['id'] ?? 0);
    $name = (string) ($p['name'] ?? '');
    $slug = toSlug($name);
    $dest = $outDir . '/' . $slug . '.' . $ext;

    $url = buildImageUrl($provider, $size, $name);
    $ok = false;
    for ($attempt = 0; $attempt <= $retries; $attempt++) {
        if (downloadToFile($url, $dest)) {
            $ok = true;
            break;
        }
        if ($attempt < $retries) {
            usleep((int) (250_000 * (1 + $attempt))); // 250ms, 500ms, ...
        }
    }

    if ($ok) {
        $downloaded++;
        if ($verbose) {
            fwrite(STDOUT, "OK   #{$id} {$name} -> {$slug}.{$ext}\n");
        }
    } else {
        $failed++;
        if ($verbose) {
            fwrite(STDOUT, "FAIL #{$id} {$name} (see {$slug}.{$ext}.error.txt)\n");
        }
    }
}

fwrite(STDOUT, "Downloaded {$downloaded} images. Failed: {$failed}\n");

