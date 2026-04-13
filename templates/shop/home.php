<section class="glass-panel p-4 p-lg-5 mb-4 position-relative overflow-hidden">
  <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
    <div>
      <p class="text-uppercase mb-2 fw-semibold" style="letter-spacing: 1.2px; color: #305294;">Curated store</p>
      <h1 class="mb-2">Find The Right Product, Fast.</h1>
      <p class="mb-0" style="color: var(--muted); max-width: 650px;">
        Browse electronics, fashion, home and wellness picks with smarter filtering and cleaner checkout flow.
      </p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <span class="soft-badge"><?= (int) $productPager['total'] ?> products</span>
      <span class="soft-badge"><?= count($categories) ?> categories</span>
      <span class="soft-badge">Fast checkout</span>
    </div>
  </div>
</section>

<section class="glass-panel p-3 p-lg-4 mb-4">
  <form class="row g-2 align-items-end" method="get">
    <input type="hidden" name="route" value="home">
    <div class="col-lg-3 col-md-6"><label class="small mb-1 text-muted">Search</label><input class="form-control field-soft" name="search" value="<?= e($filters['search']) ?>" placeholder="Headphones, lamp, shoes..."></div>
    <div class="col-lg-2 col-md-6">
      <label class="small mb-1 text-muted">Category</label>
      <select class="form-select field-soft" name="category">
        <option value="0">All categories</option>
        <?php foreach ($categories as $category): ?>
          <option value="<?= (int) $category['id'] ?>" <?= (int) $filters['category'] === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-lg-2 col-md-6"><label class="small mb-1 text-muted">Min Price</label><input class="form-control field-soft" type="number" step="0.01" min="0" name="min_price" value="<?= e((string) $filters['min_price']) ?>" placeholder="0.00"></div>
    <div class="col-lg-2 col-md-6"><label class="small mb-1 text-muted">Max Price</label><input class="form-control field-soft" type="number" step="0.01" min="0" name="max_price" value="<?= e((string) $filters['max_price']) ?>" placeholder="999.99"></div>
    <div class="col-lg-2 col-md-6">
      <label class="small mb-1 text-muted">Sort by</label>
      <select class="form-select field-soft" name="sort">
        <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Newest</option>
        <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Price low-high</option>
        <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Price high-low</option>
      </select>
    </div>
    <div class="col-lg-1 col-md-6 d-grid"><button class="btn btn-brand h-100">Apply</button></div>
  </form>
</section>

<div class="row g-3">
  <?php $i = 0; ?>
  <?php foreach ($productPager['items'] as $product): ?>
    <div class="col-xl-3 col-lg-4 col-md-6">
      <div class="product-card h-100" style="animation-delay: <?= $i * 80 ?>ms;">
        <?php
          $fallbackImage = '/assets/products/product-missing.svg';
          $imageUrl = trim((string) ($product['image_url'] ?? ''));
          if ($imageUrl === '') {
              $imageUrl = $fallbackImage;
          }
        ?>
        <img src="<?= e($imageUrl) ?>" class="card-img-top" alt="<?= e($product['name']) ?>" onerror="this.onerror=null;this.src='<?= e($fallbackImage) ?>';">
        <div class="card-body d-flex flex-column p-3">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <h5 class="card-title mb-0"><?= e($product['name']) ?></h5>
            <span class="soft-badge"><?= e($product['category_name']) ?></span>
          </div>
          <p class="small mb-3 flex-grow-1" style="color: var(--muted);"><?= e($product['description']) ?></p>
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="fw-bold fs-5"><?= e($currencySymbol) ?><?= number_format((float) $product['price'], 2) ?></div>
            <div class="small text-muted"><?= (int) $product['stock'] ?> left</div>
          </div>
          <form class="mt-auto" method="post" action="/?route=cart-add">
            <input type="hidden" name="_csrf" value="<?= csrfToken() ?>">
            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
            <input type="hidden" name="quantity" value="1">
            <button class="btn btn-brand btn-sm w-100">Add to cart</button>
          </form>
        </div>
      </div>
    </div>
    <?php $i++; ?>
  <?php endforeach; ?>
</div>

<?php if (count($productPager['items']) === 0): ?>
  <div class="glass-panel p-4 text-center mt-4">
    <h4 class="mb-2">No products found</h4>
    <p class="text-muted mb-0">Try removing some filters or changing your price range.</p>
  </div>
<?php endif; ?>

<nav class="mt-4 d-flex justify-content-center">
  <ul class="pagination">
    <?php for ($i = 1; $i <= $productPager['pages']; $i++): ?>
      <li class="page-item <?= $i === $productPager['page'] ? 'active' : '' ?>">
        <a class="page-link" href="/?route=home&page=<?= $i ?>&search=<?= urlencode($filters['search']) ?>&category=<?= (int) $filters['category'] ?>&sort=<?= urlencode($filters['sort']) ?>&min_price=<?= urlencode((string) $filters['min_price']) ?>&max_price=<?= urlencode((string) $filters['max_price']) ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
