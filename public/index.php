<?php

declare(strict_types=1);

session_start();

// Prefer Composer autoload (tests + cleaner structure).
// Fallback to manual requires to keep the app runnable without Composer.
$autoload = __DIR__ . '/../vendor/autoload.php';
if (is_file($autoload)) {
    require_once $autoload;
} else {
    require_once __DIR__ . '/../src/Helpers.php';
    require_once __DIR__ . '/../src/Database.php';
    require_once __DIR__ . '/../src/Services/AuthService.php';
    require_once __DIR__ . '/../src/Services/CatalogService.php';
    require_once __DIR__ . '/../src/Services/CartService.php';
    require_once __DIR__ . '/../src/Services/OrderService.php';
    require_once __DIR__ . '/../src/Services/PaymentService.php';
    require_once __DIR__ . '/../src/Services/EmailService.php';
    require_once __DIR__ . '/../src/Http/Router.php';
    require_once __DIR__ . '/../src/Http/App.php';
    require_once __DIR__ . '/../src/Http/Kernel.php';
    require_once __DIR__ . '/../src/Http/Controllers/ShopController.php';
    require_once __DIR__ . '/../src/Http/Controllers/AuthController.php';
    require_once __DIR__ . '/../src/Http/Controllers/AccountController.php';
    require_once __DIR__ . '/../src/Http/Controllers/CartController.php';
    require_once __DIR__ . '/../src/Http/Controllers/CheckoutController.php';
    require_once __DIR__ . '/../src/Http/Controllers/AdminController.php';
}

use App\Http\Kernel;

$routeRaw = (string) ($_GET['route'] ?? 'home');
$route = explode('&', $routeRaw, 2)[0];
$method = strtoupper($_SERVER['REQUEST_METHOD']);

if ($method === 'POST') {
    verifyCsrf();
}

$boot = Kernel::boot();
$app = $boot['app'];
$router = $boot['router'];

// Run action for the route if registered.
$result = $router->dispatch($route === '' ? 'home' : $route, $method);

$flash = flash();
$cartTotals = $app->cart->totals((float) $app->config['tax_rate'], (float) $app->config['flat_shipping'], (float) $app->config['free_shipping_threshold']);
$currencyCode = (string) ($app->config['currency_code'] ?? 'GBP');
$currencySymbol = (string) ($app->config['currency_symbol'] ?? '£');

$view = match ($route) {
    'login' => 'auth/login.php',
    'register' => 'auth/register.php',
    'forgot-password' => 'auth/forgot_password.php',
    'reset-password' => 'auth/reset_password.php',
    'cart' => 'shop/cart.php',
    'checkout' => 'shop/checkout.php',
    'order-success' => 'shop/order_success.php',
    'orders' => 'account/orders.php',
    'profile' => 'account/profile.php',
    'admin-products' => 'admin/products.php',
    'admin-orders' => 'admin/orders.php',
    default => 'shop/home.php',
};

if ($view === 'account/orders.php') {
    $result = is_array($result) ? $result : [];
    if (!isset($result['orders'])) {
        $result = array_merge($result, ['orders' => $app->orders->userOrders((int) (currentUser()['id'] ?? 0))]);
    }
    $orders = $result['orders'];
}

if ($view === 'account/profile.php') {
    requireAuth();
}

if ($view === 'admin/products.php') {
    $homeResult = $router->dispatch('home', 'GET');
    $categories = $homeResult['categories'] ?? $app->catalog->categories();

    $result = is_array($result) ? $result : [];
    if (!isset($result['adminProducts'])) {
        $result = array_merge($result, ['adminProducts' => $app->catalog->adminProducts()]);
    }
    $adminProducts = $result['adminProducts'];
}

if ($view === 'admin/orders.php') {
    $result = is_array($result) ? $result : [];
    if (!isset($result['adminOrders'])) {
        $result = array_merge($result, ['adminOrders' => $app->orders->adminOrders()]);
    }
    $adminOrders = $result['adminOrders'];
}

// Home page data (default)
if ($view === 'shop/home.php') {
    $homeResult = $router->dispatch('home', 'GET');
    $filters = [
        'search' => trim($_GET['search'] ?? ''),
        'category' => (int) ($_GET['category'] ?? 0),
        'sort' => $_GET['sort'] ?? 'newest',
        'min_price' => $_GET['min_price'] ?? '',
        'max_price' => $_GET['max_price'] ?? '',
    ];
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $productPager = $homeResult['productPager'] ?? $app->catalog->products($filters, $page);
    $categories = $homeResult['categories'] ?? $app->catalog->categories();
}

$app = $app->config;

require __DIR__ . '/../templates/layout.php';
