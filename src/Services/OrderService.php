<?php

declare(strict_types=1);

namespace App\Services;

use PDO;
use Throwable;

final class OrderService
{
    public function __construct(private PDO $pdo)
    {
    }

    public function placeOrder(array $customer, array $totals, string $paymentMethod, string $paymentStatus): int
    {
        $this->pdo->beginTransaction();

        try {
            $stmt = $this->pdo->prepare('INSERT INTO orders (user_id, customer_name, customer_email, customer_phone, shipping_address, payment_method, payment_status, subtotal, tax, shipping_fee, total) VALUES (:user_id, :customer_name, :customer_email, :customer_phone, :shipping_address, :payment_method, :payment_status, :subtotal, :tax, :shipping_fee, :total)');

            $stmt->execute([
                'user_id' => $customer['user_id'],
                'customer_name' => $customer['name'],
                'customer_email' => $customer['email'],
                'customer_phone' => $customer['phone'],
                'shipping_address' => $customer['address'],
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'subtotal' => $totals['subtotal'],
                'tax' => $totals['tax'],
                'shipping_fee' => $totals['shipping'],
                'total' => $totals['total'],
            ]);

            $orderId = (int) $this->pdo->lastInsertId();
            $itemStmt = $this->pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, line_total) VALUES (:order_id, :product_id, :product_name, :unit_price, :quantity, :line_total)');

            foreach ($totals['items'] as $item) {
                $itemStmt->execute([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'line_total' => $item['line_total'],
                ]);
            }

            $this->pdo->commit();
            return $orderId;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function userOrders(int $userId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM orders WHERE user_id = :user_id ORDER BY id DESC');
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function userOrderItems(int $userId, int $orderId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT oi.product_id, oi.product_name, oi.unit_price, oi.quantity
             FROM order_items oi
             JOIN orders o ON o.id = oi.order_id
             WHERE o.id = :order_id AND o.user_id = :user_id'
        );
        $stmt->execute([
            'order_id' => $orderId,
            'user_id' => $userId,
        ]);

        return $stmt->fetchAll();
    }

    public function adminOrders(): array
    {
        return $this->pdo->query('SELECT * FROM orders ORDER BY id DESC')->fetchAll();
    }

    public function updateStatus(int $orderId, string $status): bool
    {
        $allowed = ['processing', 'shipped', 'delivered', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $stmt = $this->pdo->prepare('UPDATE orders SET status = :status WHERE id = :id');
        return $stmt->execute(['id' => $orderId, 'status' => $status]);
    }
}
