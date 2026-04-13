<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\App;

final class ShopController
{
    public function __construct(private App $app)
    {
    }

    public function home(array $filters, int $page): array
    {
        $productPager = $this->app->catalog->products($filters, $page);
        $categories = $this->app->catalog->categories();
        $cartTotals = $this->app->cart->totals(
            (float) ($this->app->config['tax_rate'] ?? 0.08),
            (float) ($this->app->config['flat_shipping'] ?? 10.0),
            (float) ($this->app->config['free_shipping_threshold'] ?? 100.0),
        );

        return compact('productPager', 'categories', 'cartTotals');
    }
}

