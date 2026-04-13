<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\App;

final class AuthController
{
    public function __construct(private App $app)
    {
    }

    public function register(): never
    {
        $ok = $this->app->auth->register(
            trim($_POST['name'] ?? ''),
            trim($_POST['email'] ?? ''),
            (string) ($_POST['password'] ?? '')
        );

        flash(
            $ok ? 'Registration complete. You can sign in now.' : 'Registration failed. Email may already exist.',
            $ok ? 'success' : 'danger'
        );
        redirect($ok ? 'login' : 'register');
    }

    public function login(): never
    {
        $user = $this->app->auth->attempt(trim($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''));
        if ($user) {
            $_SESSION['user'] = $user;
            flash('Welcome back, ' . ($user['name'] ?? 'user') . '!', 'success');
            redirect('home');
        }

        flash('Invalid credentials.', 'danger');
        redirect('login');
    }

    public function forgotPassword(): never
    {
        $emailAddress = trim($_POST['email'] ?? '');
        $token = $this->app->auth->createPasswordResetToken($emailAddress);
        if ($token) {
            @mail(
                $emailAddress,
                'Password reset',
                'Reset your password at ' . ($this->app->config['url'] ?? 'http://localhost:8000') . '/?route=reset-password&token=' . $token
            );
        }

        flash('If this email exists, a reset link has been sent.', 'info');
        redirect('forgot-password');
    }

    public function resetPassword(): never
    {
        $ok = $this->app->auth->resetPassword((string) ($_POST['token'] ?? ''), (string) ($_POST['password'] ?? ''));
        flash(
            $ok ? 'Password reset successful. Please sign in.' : 'Reset token is invalid or expired.',
            $ok ? 'success' : 'danger'
        );
        redirect($ok ? 'login' : 'forgot-password');
    }

    public function logout(): never
    {
        session_destroy();
        session_start();
        flash('Signed out.', 'info');
        redirect('home');
    }
}

