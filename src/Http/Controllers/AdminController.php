<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\App;

final class AdminController
{
    public function __construct(private App $app)
    {
    }

    public function saveProduct(): never
    {
        requireAdmin();

        $productId = (int) ($_POST['id'] ?? 0);
        $imageUrl = trim($_POST['image_url'] ?? '');

        if (isset($_FILES['image_file']) && is_array($_FILES['image_file']) && ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $tmpName = (string) ($_FILES['image_file']['tmp_name'] ?? '');
            $originalName = (string) ($_FILES['image_file']['name'] ?? '');
            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'svg'];

            if (is_uploaded_file($tmpName) && in_array($extension, $allowedExtensions, true)) {
                $uploadDir = __DIR__ . '/../../../public/uploads/products';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }

                $baseName = preg_replace('/[^a-zA-Z0-9_-]+/', '-', strtolower(pathinfo($originalName, PATHINFO_FILENAME)));
                $baseName = trim((string) $baseName, '-');
                if ($baseName === '') {
                    $baseName = 'product';
                }

                $fileName = $baseName . '-' . time() . '.' . $extension;
                $destination = $uploadDir . '/' . $fileName;

                if (move_uploaded_file($tmpName, $destination)) {
                    $imageUrl = '/uploads/products/' . $fileName;
                }
            }
        }

        if ($imageUrl === '' && $productId > 0) {
            $existing = $this->app->catalog->findProduct($productId);
            $imageUrl = trim((string) ($existing['image_url'] ?? ''));
        }

        if ($imageUrl === '') {
            $imageUrl = '/assets/products/product-missing.svg';
        }

        $this->app->catalog->saveProduct([
            'id' => $productId,
            'category_id' => (int) ($_POST['category_id'] ?? 1),
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'price' => (float) ($_POST['price'] ?? 0),
            'stock' => (int) ($_POST['stock'] ?? 0),
            'image_url' => $imageUrl,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ]);

        flash('Product saved.', 'success');
        redirect('admin-products');
    }

    public function deleteProduct(): never
    {
        requireAdmin();
        $this->app->catalog->deleteProduct((int) ($_POST['id'] ?? 0));
        flash('Product deleted.', 'info');
        redirect('admin-products');
    }

    public function updateOrderStatus(): never
    {
        requireAdmin();
        $this->app->orders->updateStatus((int) ($_POST['id'] ?? 0), (string) ($_POST['status'] ?? 'processing'));
        flash('Order status updated.', 'success');
        redirect('admin-orders');
    }

    public function products(): array
    {
        requireAdmin();
        return ['adminProducts' => $this->app->catalog->adminProducts()];
    }

    public function orders(): array
    {
        requireAdmin();
        return ['adminOrders' => $this->app->orders->adminOrders()];
    }
}

