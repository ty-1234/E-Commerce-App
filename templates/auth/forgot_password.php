<h2>Forgot Password</h2>
<form method="post" action="/?route=forgot-password" class="col-md-5">
  <input type="hidden" name="_csrf" value="<?= csrfToken() ?>">
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input class="form-control" type="email" name="email" required>
  </div>
  <button class="btn btn-dark">Send reset link</button>
</form>
