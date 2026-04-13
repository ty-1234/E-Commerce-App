<?php

declare(strict_types=1);

return [
    'name' => env('APP_NAME', 'SimpleStore'),
    'url' => env('APP_URL', 'http://localhost:8000'),
    'env' => env('APP_ENV', 'production'),
    'debug' => filter_var(env('APP_DEBUG', false), FILTER_VALIDATE_BOOL),
    'currency_code' => env('APP_CURRENCY_CODE', 'GBP'),
    'currency_symbol' => env('APP_CURRENCY_SYMBOL', '£'),
    'tax_rate' => 0.08,
    'flat_shipping' => 10.00,
    'free_shipping_threshold' => 100.00,
];
