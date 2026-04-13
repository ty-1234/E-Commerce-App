<?php $orderId = (int) ($_GET['id'] ?? 0); ?>
<div class="text-center py-5">
  <h2>Order placed</h2>
  <p>Your order #<?= $orderId ?> has been created successfully.</p>
  <a href="/?route=orders" class="btn btn-primary">View my orders</a>
</div>
