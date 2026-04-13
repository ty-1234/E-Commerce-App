<h2>Shopping Cart</h2>
<form method="post" action="/?route=cart-update">
  <input type="hidden" name="_csrf" value="<?= csrfToken() ?>">
  <div class="table-responsive">
    <table class="table">
      <thead><tr><th>Product</th><th>Price</th><th width="120">Qty</th><th>Total</th></tr></thead>
      <tbody>
      <?php foreach ($cartTotals['items'] as $item): ?>
        <tr>
          <td><?= e($item['name']) ?></td>
          <td><?= e($currencySymbol) ?><?= number_format((float) $item['price'], 2) ?></td>
          <td><input class="form-control" type="number" min="0" name="qty[<?= (int) $item['product_id'] ?>]" value="<?= (int) $item['quantity'] ?>"></td>
          <td><?= e($currencySymbol) ?><?= number_format((float) $item['line_total'], 2) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <button class="btn btn-outline-primary">Update cart</button>
</form>

<div class="mt-4 col-md-4 ms-auto">
  <ul class="list-group">
    <li class="list-group-item d-flex justify-content-between"><span>Subtotal</span><strong><?= e($currencySymbol) ?><?= number_format($cartTotals['subtotal'], 2) ?></strong></li>
    <li class="list-group-item d-flex justify-content-between"><span>Tax</span><strong><?= e($currencySymbol) ?><?= number_format($cartTotals['tax'], 2) ?></strong></li>
    <li class="list-group-item d-flex justify-content-between"><span>Shipping</span><strong><?= e($currencySymbol) ?><?= number_format($cartTotals['shipping'], 2) ?></strong></li>
    <li class="list-group-item d-flex justify-content-between"><span>Total</span><strong><?= e($currencySymbol) ?><?= number_format($cartTotals['total'], 2) ?></strong></li>
  </ul>
  <a href="/?route=checkout" class="btn btn-dark w-100 mt-3 <?= count($cartTotals['items']) === 0 ? 'disabled' : '' ?>">Proceed to checkout</a>
</div>
