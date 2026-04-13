<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\App;

final class CheckoutController
{
    public function __construct(private App $app)
    {
    }

    public function checkout(): never
    {
        $totals = $this->app->cart->totals(
            (float) ($this->app->config['tax_rate'] ?? 0.08),
            (float) ($this->app->config['flat_shipping'] ?? 10.0),
            (float) ($this->app->config['free_shipping_threshold'] ?? 100.0),
        );

        if (count($totals['items']) === 0) {
            flash('Your cart is empty.', 'warning');
            redirect('home');
        }

        $user = currentUser();
        $customer = [
            'user_id' => $user['id'] ?? null,
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
        ];

        $payMethod = $_POST['payment_method'] ?? 'cod';
        $charge = $this->app->payment->charge($payMethod, (float) $totals['total'], ['email' => $customer['email']]);

        if (!$charge['ok']) {
            flash($charge['message'] ?? 'Payment failed.', 'danger');
            redirect('checkout');
        }

        $orderId = $this->app->orders->placeOrder($customer, $totals, $payMethod, $charge['status']);
        $this->app->email->sendOrderConfirmation($customer['email'], $orderId, (float) $totals['total']);
        $this->app->cart->clear();

        flash('Order placed successfully. Order #' . $orderId, 'success');
        header('Location: /?route=order-success&id=' . $orderId);
        exit;
    }
}

