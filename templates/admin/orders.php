<h2>Admin: Orders</h2>
<div class="table-responsive">
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Customer</th><th>Email</th><th>Status</th><th>Total</th><th>Date</th><th>Update</th></tr></thead>
  <tbody>
    <?php foreach ($adminOrders as $order): ?>
      <tr>
        <td><?= (int) $order['id'] ?></td>
        <td><?= e($order['customer_name']) ?></td>
        <td><?= e($order['customer_email']) ?></td>
        <td><?= e($order['status']) ?></td>
        <td><?= e($currencySymbol) ?><?= number_format((float) $order['total'], 2) ?></td>
        <td><?= e($order['created_at']) ?></td>
        <td>
          <form method="post" action="/?route=admin-order-status" class="d-flex gap-2">
            <input type="hidden" name="_csrf" value="<?= csrfToken() ?>">
            <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
            <select class="form-select form-select-sm" name="status">
              <?php foreach (['processing', 'shipped', 'delivered', 'cancelled'] as $status): ?>
                <option value="<?= $status ?>" <?= $order['status'] === $status ? 'selected' : '' ?>><?= ucfirst($status) ?></option>
              <?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-primary">Save</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
