<?php
// users_show.php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/functions.php';
require_login();
require_once __DIR__ . '/inc/header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT id, name, email, avatar, created_at, updated_at FROM users WHERE id = ?");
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
      <div class="card-body text-center">
        <img src="<?php echo e($user['avatar'] ? 'uploads/' . e($user['avatar']) : 'https://via.placeholder.com/140'); ?>"
             class="avatar-lg mb-3" alt="avatar">
        <h3><?php echo e($user['name']); ?></h3>
        <p class="text-muted"><?php echo e($user['email']); ?></p>
        <p class="small text-muted">Создан: <?php echo e($user['created_at']); ?> • Обновлён: <?php echo e($user['updated_at']); ?></p>

        <div class="mt-3">
          <a href="users_edit.php?id=<?php echo e($user['id']); ?>" class="btn btn-secondary">Edit</a>
          <a href="dashboard.php" class="btn btn-outline-secondary">Back</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/inc/footer.php'; ?>

