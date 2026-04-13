<?php $token = (string) ($_GET['token'] ?? ''); ?>
<h2>Reset Password</h2>
<form method="post" action="/?route=reset-password" class="col-md-5">
  <input type="hidden" name="_csrf" value="<?= csrfToken() ?>">
  <input type="hidden" name="token" value="<?= e($token) ?>">
  <div class="mb-3">
    <label class="form-label">New Password</label>
    <input class="form-control" type="password" name="password" minlength="6" required>
  </div>
  <button class="btn btn-dark">Update password</button>
</form>
