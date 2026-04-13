<?php

declare(strict_types=1);

namespace App\Services;

use PDO;

final class AuthService
{
    public function __construct(private PDO $pdo)
    {
    }

    public function register(string $name, string $email, string $password): bool
    {
        $stmt = $this->pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            return false;
        }

        $insert = $this->pdo->prepare(
            'INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :password_hash, :role)'
        );

        return $insert->execute([
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'customer',
        ]);
    }

    public function attempt(string $email, string $password): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, name, email, password_hash, role, phone, address FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }

        unset($user['password_hash']);
        return $user;
    }

    public function updateProfile(int $userId, string $name, string $phone, string $address): bool
    {
        $stmt = $this->pdo->prepare('UPDATE users SET name = :name, phone = :phone, address = :address WHERE id = :id');
        return $stmt->execute([
            'id' => $userId,
            'name' => $name,
            'phone' => $phone,
            'address' => $address,
        ]);
    }

    public function createPasswordResetToken(string $email): ?string
    {
        $userStmt = $this->pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $userStmt->execute(['email' => $email]);
        $user = $userStmt->fetch();
        if (!$user) {
            return null;
        }

        $token = bin2hex(random_bytes(24));
        $stmt = $this->pdo->prepare(
            'INSERT INTO password_resets (user_id, reset_token, expires_at) VALUES (:user_id, :reset_token, DATE_ADD(NOW(), INTERVAL 1 HOUR))'
        );
        $stmt->execute([
            'user_id' => $user['id'],
            'reset_token' => $token,
        ]);

        return $token;
    }

    public function resetPassword(string $token, string $newPassword): bool
    {
        $resetStmt = $this->pdo->prepare(
            'SELECT id, user_id FROM password_resets
             WHERE reset_token = :token AND used_at IS NULL AND expires_at > NOW()
             ORDER BY id DESC LIMIT 1'
        );
        $resetStmt->execute(['token' => $token]);
        $reset = $resetStmt->fetch();
        if (!$reset) {
            return false;
        }

        $updateUser = $this->pdo->prepare('UPDATE users SET password_hash = :password_hash WHERE id = :id');
        $updateUser->execute([
            'id' => $reset['user_id'],
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);

        $markUsed = $this->pdo->prepare('UPDATE password_resets SET used_at = NOW() WHERE id = :id');
        $markUsed->execute(['id' => $reset['id']]);

        return true;
    }
}
