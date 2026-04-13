<?php

declare(strict_types=1);

namespace App\Services;

use PDO;

final class CatalogService
{
    public function __construct(private PDO $pdo)
    {
    }

    public function categories(): array
    {
        return $this->pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
    }

    public function products(array $filters, int $page, int $perPage = 8): array
    {
        $where = ['p.is_active = 1'];
        $params = [];

        if (!empty($filters['search'])) {
            $where[] = '(p.name LIKE :q OR p.description LIKE :q)';
            $params['q'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['category'])) {
            $where[] = 'p.category_id = :category';
            $params['category'] = (int) $filters['category'];
        }

        if (!empty($filters['min_price'])) {
            $where[] = 'p.price >= :min_price';
            $params['min_price'] = (float) $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $where[] = 'p.price <= :max_price';
            $params['max_price'] = (float) $filters['max_price'];
        }

        $sort = match ($filters['sort'] ?? '') {
            'price_asc' => 'p.price ASC',
            'price_desc' => 'p.price DESC',
            'newest' => 'p.created_at DESC',
            default => 'p.id DESC',
        };

        $whereSql = implode(' AND ', $where);
        $countStmt = $this->pdo->prepare("SELECT COUNT(*) AS total FROM products p WHERE {$whereSql}");
        $countStmt->execute($params);
        $total = (int) ($countStmt->fetch()['total'] ?? 0);

        $offset = ($page - 1) * $perPage;
        $sql = "SELECT p.*, c.name AS category_name FROM products p
                JOIN categories c ON c.id = p.category_id
                WHERE {$whereSql}
                ORDER BY {$sort}
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'pages' => (int) max(1, ceil($total / $perPage)),
        ];
    }

    public function findProduct(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id WHERE p.id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();
        return $product ?: null;
    }

    public function adminProducts(): array
    {
        return $this->pdo->query('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id ORDER BY p.id DESC')->fetchAll();
    }

    public function saveProduct(array $payload): bool
    {
        if (!empty($payload['id'])) {
            $stmt = $this->pdo->prepare('UPDATE products SET category_id = :category_id, name = :name, description = :description, price = :price, stock = :stock, image_url = :image_url, is_active = :is_active WHERE id = :id');
            return $stmt->execute($payload);
        }

        unset($payload['id']);
        $stmt = $this->pdo->prepare('INSERT INTO products (category_id, name, description, price, stock, image_url, is_active) VALUES (:category_id, :name, :description, :price, :stock, :image_url, :is_active)');
        return $stmt->execute($payload);
    }

    public function deleteProduct(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
