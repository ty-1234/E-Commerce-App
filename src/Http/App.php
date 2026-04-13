<?php

declare(strict_types=1);

namespace App\Http;

use App\Services\AuthService;
use App\Services\CartService;
use App\Services\CatalogService;
use App\Services\EmailService;
use App\Services\OrderService;
use App\Services\PaymentService;

final class App
{
    public array $config;
    public AuthService $auth;
    public CatalogService $catalog;
    public CartService $cart;
    public OrderService $orders;
    public PaymentService $payment;
    public EmailService $email;

    public function __construct(
        array $config,
        AuthService $auth,
        CatalogService $catalog,
        CartService $cart,
        OrderService $orders,
        PaymentService $payment,
        EmailService $email,
    ) {
        $this->config = $config;
        $this->auth = $auth;
        $this->catalog = $catalog;
        $this->cart = $cart;
        $this->orders = $orders;
        $this->payment = $payment;
        $this->email = $email;
    }
}

