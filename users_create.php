<?php
// users_create.php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/functions.php';
require_login();
require_once __DIR__ . '/inc/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4>Create User</h4>
        <form method="post" action="users_store.php" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
          <div class="mb-3">
            <label class="form-label">Имя</label>
            <input name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Пароль</label>
            <input name="password" type="password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Аватар (jpg, png, webp, до 2MB)</label>
            <input name="avatar" type="file" accept="image/*" class="form-control">
          </div>
          <div class="d-grid">
            <button class="btn btn-success">Создать</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/inc/footer.php'; ?>

