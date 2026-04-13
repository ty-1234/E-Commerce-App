<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\App;

final class AccountController
{
    public function __construct(private App $app)
    {
    }

    public function updateProfile(): never
    {
        requireAuth();
        $user = currentUser();

        $this->app->auth->updateProfile(
            (int) ($user['id'] ?? 0),
            trim($_POST['name'] ?? ''),
            trim($_POST['phone'] ?? ''),
            trim($_POST['address'] ?? '')
        );

        $_SESSION['user']['name'] = trim($_POST['name'] ?? '');
        $_SESSION['user']['phone'] = trim($_POST['phone'] ?? '');
        $_SESSION['user']['address'] = trim($_POST['address'] ?? '');

        flash('Profile updated.', 'success');
        redirect('profile');
    }

    public function orders(): array
    {
        requireAuth();
        return ['orders' => $this->app->orders->userOrders((int) (currentUser()['id'] ?? 0))];
    }
}

