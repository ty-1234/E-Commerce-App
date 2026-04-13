<?php

declare(strict_types=1);

namespace App\Services;

final class CartService
{
    public function all(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public function add(array $product, int $quantity): void
    {
        $cart = $_SESSION['cart'] ?? [];
        $id = (int) $product['id'];

        if (!isset($cart[$id])) {
            $cart[$id] = [
                'product_id' => $id,
                'name' => $product['name'],
                'price' => (float) $product['price'],
                'quantity' => 0,
            ];
        }

        $cart[$id]['quantity'] += max(1, $quantity);
        $_SESSION['cart'] = $cart;
    }

    public function update(int $productId, int $quantity): void
    {
        $cart = $_SESSION['cart'] ?? [];
        if (!isset($cart[$productId])) {
            return;
        }

        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId]['quantity'] = $quantity;
        }

        $_SESSION['cart'] = $cart;
    }

    public function clear(): void
    {
        unset($_SESSION['cart']);
    }

    public function totals(float $taxRate, float $shippingFlat, float $freeShippingThreshold): array
    {
        $items = array_values($this->all());
        $subtotal = 0.0;

        foreach ($items as &$item) {
            $item['line_total'] = round($item['price'] * $item['quantity'], 2);
            $subtotal += $item['line_total'];
        }

        $tax = round($subtotal * $taxRate, 2);
        $shipping = $subtotal >= $freeShippingThreshold || $subtotal <= 0 ? 0.0 : $shippingFlat;
        $total = round($subtotal + $tax + $shipping, 2);

        return [
            'items' => $items,
            'subtotal' => round($subtotal, 2),
            'tax' => $tax,
            'shipping' => $shipping,
            'total' => $total,
        ];
    }
}