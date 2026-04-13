<?php

declare(strict_types=1);

namespace App\Services;

final class EmailService
{
    public function sendOrderConfirmation(string $to, int $orderId, float $total): void
    {
        $subject = "Order #{$orderId} confirmation";
        $message = "Thank you for your purchase. Order #{$orderId} total: " . number_format($total, 2);
        @mail($to, $subject, $message);
    }
}
