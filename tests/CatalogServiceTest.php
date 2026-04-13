<?php

declare(strict_types=1);

use App\Services\CatalogService;
use PHPUnit\Framework\TestCase;

final class CatalogServiceTest extends TestCase
{
    public function testProductsPagerReturnsItemsAndTotals(): void
    {
        $pdo = new PDO('sqlite::memory:');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $pdo->exec('CREATE TABLE categories (id INTEGER PRIMARY KEY, name TEXT NOT NULL);');
        $pdo->exec('CREATE TABLE products (
            id INTEGER PRIMARY KEY,
            category_id INTEGER NOT NULL,
            name TEXT NOT NULL,
            description TEXT NOT NULL,
            price REAL NOT NULL,
            stock INTEGER NOT NULL DEFAULT 0,
            image_url TEXT NULL,
            is_active INTEGER NOT NULL DEFAULT 1,
            created_at TEXT NULL
        );');

        $pdo->exec("INSERT INTO categories (id, name) VALUES (1, 'Electronics');");
        $pdo->exec("INSERT INTO products (id, category_id, name, description, price, stock, image_url, is_active, created_at)
                    VALUES (1, 1, 'Wireless Headphones', 'Nice', 99.99, 5, '/assets/x.jpg', 1, '2026-01-01');");

        $service = new CatalogService($pdo);
        $pager = $service->products(['search' => '', 'category' => 0, 'sort' => 'newest'], 1, 8);

        $this->assertSame(1, $pager['total']);
        $this->assertSame(1, $pager['page']);
        $this->assertSame(1, $pager['pages']);
        $this->assertCount(1, $pager['items']);
        $this->assertSame('Wireless Headphones', $pager['items'][0]['name']);
    }
}

