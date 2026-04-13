<h2>Checkout</h2>
<?php $user = currentUser(); ?>
<form method="post" action="/?route=checkout" class="row g-3">
  <input type="hidden" name="_csrf" value="<?= csrfToken() ?>">
  <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" name="name" required value="<?= e($user['name'] ?? '') ?>"></div>
  <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required value="<?= e($user['email'] ?? '') ?>"></div>
  <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= e($user['phone'] ?? '') ?>"></div>
  <div class="col-md-6"><label class="form-label">Payment</label>
    <select class="form-select" name="payment_method" required>
      <option value="stripe">Stripe</option>
      <option value="paypal">PayPal</option>
      <option value="cod">Cash on delivery</option>
    </select>
  </div>
  <div class="col-12"><label class="form-label">Shipping address</label><textarea class="form-control" name="address" rows="3" required><?= e($user['address'] ?? '') ?></textarea></div>
  <div class="col-12">
    <div class="alert alert-secondary">Order total: <strong><?= e($currencySymbol) ?><?= number_format($cartTotals['total'], 2) ?></strong> <span class="small text-muted">(<?= e($currencyCode) ?>)</span></div>
    <button class="btn btn-success">Confirm and pay</button>
  </div>
</form>
