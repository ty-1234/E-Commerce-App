<?php

declare(strict_types=1);

// Router for PHP's built-in server when started from repo root.
// Usage: php -S localhost:8000 serve.php

$publicRoot = __DIR__ . DIRECTORY_SEPARATOR . 'public';
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uriPath = is_string($uriPath) ? $uriPath : '/';

// Prevent path traversal; normalize to a relative path.
$relative = ltrim($uriPath, '/');
$relative = str_replace(['..\\', '../', "\0"], '', $relative);
$candidate = $publicRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);

if ($relative !== '' && is_file($candidate)) {
    return false; // serve the requested file as-is
}

require $publicRoot . DIRECTORY_SEPARATOR . 'index.php';

