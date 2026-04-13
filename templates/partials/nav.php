<?php $user = currentUser(); ?>
<nav class="navbar navbar-expand-lg sticky-top py-3" style="background: rgba(10, 20, 40, 0.88); backdrop-filter: blur(8px);">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="/?route=home">
      <span class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: linear-gradient(135deg, #ff8f3d, #ffd36b); color: #1c2538; font-weight: 800;">S</span>
      <span style="color: #ffffff; letter-spacing: 0.3px;">SimpleStore</span>
    </a>
    <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto ms-lg-3 gap-lg-1">
        <li class="nav-item"><a class="nav-link text-white-50 hover-link" href="/?route=home">Home</a></li>
        <li class="nav-item"><a class="nav-link text-white-50 hover-link" href="/?route=home">Shop</a></li>
        <li class="nav-item">
          <a class="nav-link text-white-50 hover-link d-flex align-items-center gap-2" href="/?route=cart">
            Cart <span class="badge rounded-pill text-bg-light"><?= count($cartTotals['items']) ?></span>
          </a>
        </li>
        <?php if ($user): ?>
          <li class="nav-item"><a class="nav-link text-white-50 hover-link" href="/?route=orders">My Orders</a></li>
          <li class="nav-item"><a class="nav-link text-white-50 hover-link" href="/?route=profile">Profile</a></li>
          <?php if (($user['role'] ?? 'customer') === 'admin'): ?>
            <li class="nav-item"><a class="nav-link text-white-50 hover-link" href="/?route=admin-products">Admin Products</a></li>
            <li class="nav-item"><a class="nav-link text-white-50 hover-link" href="/?route=admin-orders">Admin Orders</a></li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav ms-auto">
        <?php if ($user): ?>
          <li class="nav-item"><span class="navbar-text me-3 text-white-50">Hi, <?= e($user['name']) ?></span></li>
          <li class="nav-item"><a class="nav-link text-white hover-link" href="/?route=logout">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link text-white-50 hover-link" href="/?route=login">Login</a></li>
          <li class="nav-item"><a class="nav-link text-white hover-link" href="/?route=register">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
