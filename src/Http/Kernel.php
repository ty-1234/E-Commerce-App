<?php

declare(strict_types=1);

namespace App\Http;

use App\Database;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ShopController;
use App\Services\AuthService;
use App\Services\CartService;
use App\Services\CatalogService;
use App\Services\EmailService;
use App\Services\OrderService;
use App\Services\PaymentService;

final class Kernel
{
    /**
     * Boot the application and return:
     * - app: App container
     * - router: Router with actions registered
     */
    public static function boot(): array
    {
        loadEnv(__DIR__ . '/../../.env');

        $config = require __DIR__ . '/../../config/app.php';
        $dbConfig = require __DIR__ . '/../../config/database.php';

        $database = new Database($dbConfig);
        $pdo = $database->pdo();

        $app = new App(
            $config,
            new AuthService($pdo),
            new CatalogService($pdo),
            new CartService(),
            new OrderService($pdo),
            new PaymentService(),
            new EmailService(),
        );

        $router = new Router();

        $auth = new AuthController($app);
        $account = new AccountController($app);
        $cart = new CartController($app);
        $checkout = new CheckoutController($app);
        $admin = new AdminController($app);
        $shop = new ShopController($app);

        // POST actions
        $router->post('register', fn() => $auth->register());
        $router->post('login', fn() => $auth->login());
        $router->post('forgot-password', fn() => $auth->forgotPassword());
        $router->post('reset-password', fn() => $auth->resetPassword());
        $router->post('profile', fn() => $account->updateProfile());

        $router->post('cart-add', fn() => $cart->add());
        $router->post('cart-update', fn() => $cart->update());
        $router->post('reorder', fn() => $cart->reorder());
        $router->post('checkout', fn() => $checkout->checkout());

        $router->post('admin-product-save', fn() => $admin->saveProduct());
        $router->post('admin-product-delete', fn() => $admin->deleteProduct());
        $router->post('admin-order-status', fn() => $admin->updateOrderStatus());

        // GET actions that return view data
        $router->get('logout', fn() => $auth->logout());
        $router->get('home', function () use ($shop) {
            $filters = [
                'search' => trim($_GET['search'] ?? ''),
                'category' => (int) ($_GET['category'] ?? 0),
                'sort' => $_GET['sort'] ?? 'newest',
                'min_price' => $_GET['min_price'] ?? '',
                'max_price' => $_GET['max_price'] ?? '',
            ];
            $page = max(1, (int) ($_GET['page'] ?? 1));
            return $shop->home($filters, $page);
        });

        $router->get('orders', fn() => $account->orders());
        $router->get('admin-products', fn() => $admin->products());
        $router->get('admin-orders', fn() => $admin->orders());

        return compact('app', 'router');
    }
}

