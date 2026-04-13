<h2>Sign In</h2>
<form method="post" action="/?route=login" class="col-md-5">
  <input type="hidden" name="_csrf" value="<?= csrfToken() ?>">
  <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
  <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
  <button class="btn btn-dark">Sign In</button>
</form>
<p class="mt-3"><a href="/?route=forgot-password">Forgot password?</a></p>
