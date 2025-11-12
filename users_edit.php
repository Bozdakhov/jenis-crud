<?php
// users_edit.php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/functions.php';
require_login();
require_once __DIR__ . '/inc/header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT id, name, email, avatar FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) {
    flash('error','Пользователь не найден.');
    redirect('dashboard.php');
}
?>
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4>Edit User</h4>
        <form method="post" action="users_update.php" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
          <input type="hidden" name="id" value="<?php echo e($user['id']); ?>">
          <div class="mb-3">
            <label class="form-label">Имя</label>
            <input name="name" class="form-control" value="<?php echo e($user['name']); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" value="<?php echo e($user['email']); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Новый пароль (оставьте пустым, чтобы не менять)</label>
            <input name="password" type="password" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Аватар</label>
            <div class="mb-2">
              <img src="<?php echo e($user['avatar'] ? 'uploads/' . e($user['avatar']) : 'https://via.placeholder.com/80'); ?>" class="avatar-sm" alt="">
            </div>
            <input name="avatar" type="file" accept="image/*" class="form-control">
          </div>
          <div class="d-grid">
            <button class="btn btn-primary">Сохранить</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/inc/footer.php'; ?>

