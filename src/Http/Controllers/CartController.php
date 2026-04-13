<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\App;

final class CartController
{
    public function __construct(private App $app)
    {
    }

    public function add(): never
    {
        $product = $this->app->catalog->findProduct((int) ($_POST['product_id'] ?? 0));
        if ($product) {
            $this->app->cart->add($product, (int) ($_POST['quantity'] ?? 1));
            flash('Product added to cart.', 'success');
        }
        redirect('cart');
    }

    public function update(): never
    {
        foreach (($_POST['qty'] ?? []) as $id => $qty) {
            $this->app->cart->update((int) $id, (int) $qty);
        }
        flash('Cart updated.', 'success');
        redirect('cart');
    }

    public function reorder(): never
    {
        requireAuth();
        $orderId = (int) ($_POST['order_id'] ?? 0);
        $items = $this->app->orders->userOrderItems((int) (currentUser()['id'] ?? 0), $orderId);
        foreach ($items as $item) {
            $product = $this->app->catalog->findProduct((int) $item['product_id']);
            if ($product) {
                $this->app->cart->add($product, (int) $item['quantity']);
            }
        }
        flash('Order items added to cart.', 'success');
        redirect('cart');
    }
}

