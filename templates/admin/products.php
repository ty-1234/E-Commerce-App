<h2>Admin: Products</h2>
<div class="card p-3 mb-4">
  <h5>Add / Update Product</h5>
  <form method="post" action="/?route=admin-product-save" class="row g-2" enctype="multipart/form-data">
    <input type="hidden" name="_csrf" value="<?= csrfToken() ?>">
    <div class="col-md-1"><input class="form-control" name="id" placeholder="ID"></div>
    <div class="col-md-2">
      <select class="form-select" name="category_id" required>
        <?php foreach ($categories as $category): ?>
          <option value="<?= (int) $category['id'] ?>"><?= e($category['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2"><input class="form-control" name="name" placeholder="Name" required></div>
    <div class="col-md-2"><input class="form-control" type="number" step="0.01" name="price" placeholder="Price" required></div>
    <div class="col-md-1"><input class="form-control" type="number" name="stock" placeholder="Stock" required></div>
    <div class="col-md-3"><input class="form-control" name="image_url" placeholder="Image URL or local path"></div>
    <div class="col-md-1 form-check align-self-center"><input class="form-check-input" type="checkbox" name="is_active" checked> Active</div>
    <div class="col-md-4"><input class="form-control" type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.svg"></div>
    <div class="col-md-8 small text-muted align-self-center">Upload a local image to store it in <code>public/uploads/products</code>. Upload takes priority over URL.</div>
    <div class="col-12"><textarea class="form-control" name="description" rows="2" placeholder="Description" required></textarea></div>
    <div class="col-12"><button class="btn btn-success">Save product</button></div>
  </form>
</div>

<div class="table-responsive">
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Active</th><th>Action</th></tr></thead>
  <tbody>
    <?php foreach ($adminProducts as $product): ?>
      <tr>
        <td><?= (int) $product['id'] ?></td>
        <td><?= e($product['name']) ?></td>
        <td><?= e($product['category_name']) ?></td>
        <td><?= e($currencySymbol) ?><?= number_format((float) $product['price'], 2) ?></td>
        <td><?= (int) $product['stock'] ?></td>
        <td><?= (int) $product['is_active'] === 1 ? 'Yes' : 'No' ?></td>
        <td>
          <form method="post" action="/?route=admin-product-delete" onsubmit="return confirm('Delete product?')">
            <input type="hidden" name="_csrf" value="<?= csrfToken() ?>">
            <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
            <button class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
