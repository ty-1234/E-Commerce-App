<?php

declare(strict_types=1);

namespace App\Services;

final class PaymentService
{
    public function charge(string $method, float $amount, array $context = []): array
    {
        if (!in_array($method, ['stripe', 'paypal', 'cod'], true)) {
            return ['ok' => false, 'message' => 'Unsupported payment method.'];
        }

        if ($method === 'cod') {
            return ['ok' => true, 'status' => 'pending', 'transaction_id' => null];
        }

        return [
            'ok' => true,
            'status' => 'paid',
            'transaction_id' => strtoupper($method) . '-' . bin2hex(random_bytes(4)),
        ];
    }
}