<h2>My Orders</h2>
<div class="table-responsive">
<table class="table table-striped">
  <thead><tr><th>#</th><th>Status</th><th>Payment</th><th>Total</th><th>Date</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($orders as $order): ?>
      <tr>
        <td><?= (int) $order['id'] ?></td>
        <td><?= e($order['status']) ?></td>
        <td><?= e($order['payment_method']) ?> (<?= e($order['payment_status']) ?>)</td>
        <td><?= e($currencySymbol) ?><?= number_format((float) $order['total'], 2) ?></td>
        <td><?= e($order['created_at']) ?></td>
        <td>
          <form method="post" action="/?route=reorder">
            <input type="hidden" name="_csrf" value="<?= csrfToken() ?>">
            <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
            <button class="btn btn-sm btn-outline-dark">Reorder</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
