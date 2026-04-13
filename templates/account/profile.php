<?php $user = currentUser(); ?>
<h2>My Profile</h2>
<form method="post" action="/?route=profile" class="col-md-6">
  <input type="hidden" name="_csrf" value="<?= csrfToken() ?>">
  <div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= e($user['name'] ?? '') ?>" required></div>
  <div class="mb-3"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= e($user['phone'] ?? '') ?>"></div>
  <div class="mb-3"><label class="form-label">Address</label><textarea class="form-control" name="address" rows="3"><?= e($user['address'] ?? '') ?></textarea></div>
  <button class="btn btn-primary">Save changes</button>
</form>
