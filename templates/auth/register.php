<h2>Create Account</h2>
<form method="post" action="/?route=register" class="col-md-5">
  <input type="hidden" name="_csrf" value="<?= csrfToken() ?>">
  <div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" required></div>
  <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
  <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required minlength="6"></div>
  <button class="btn btn-dark">Register</button>
</form>
