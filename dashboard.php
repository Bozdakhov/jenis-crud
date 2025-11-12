<?php
// dashboard.php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/functions.php';
require_login();
require_once __DIR__ . '/inc/header.php';

// Получаем все пользователей
$stmt = $pdo->query("SELECT id, name, email, avatar, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>
<div class="row">
  <div class="col-md-8">
    <div class="card mb-4">
      <div class="card-body d-flex align-items-center">
        <div>
          <h4 class="mb-0">Привет, <?php echo e('User'); // можно загрузить имя текущего пользователя ?></h4>
          <p class="text-muted mb-0">Здесь список всех пользователей.</p>
        </div>
        <div class="ms-auto">
          <a href="users_create.php" class="btn btn-light">+ Создать пользователя</a>
        </div>
      </div>
    </div>

    <div class="row row-cols-1 g-3">
    <?php foreach ($users as $u): ?>
      <div class="col">
        <div class="card shadow-sm">
          <div class="card-body d-flex align-items-center">
            <img src="<?php echo e($u['avatar'] ? 'uploads/' . e($u['avatar']) : 'https://via.placeholder.com/80x80?text=Avatar'); ?>"
                 class="avatar-sm me-3" alt="avatar">
            <div>
              <h5 class="mb-1"><?php echo e($u['name']); ?></h5>
              <div class="text-muted small"><?php echo e($u['email']); ?> • <?php echo e($u['created_at']); ?></div>
            </div>
            <div class="ms-auto">
              <a href="users_show.php?id=<?php echo e($u['id']); ?>" class="btn btn-sm btn-outline-primary">View</a>
              <a href="users_edit.php?id=<?php echo e($u['id']); ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
              <form method="post" action="users_delete.php" class="d-inline-block" onsubmit="return confirm('Удалить пользователя?');">
                <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
                <input type="hidden" name="id" value="<?php echo e($u['id']); ?>">
                <button class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    </div>

  </div>

  <div class="col-md-4">
    <div class="card card-hero mb-3 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <?php
          // получим данные текущего пользователя для профиля в правой колонке
          $stmt2 = $pdo->prepare("SELECT id, name, email, avatar FROM users WHERE id = ?");
          $stmt2->execute([current_user_id()]);
          $me = $stmt2->fetch();
        ?>
        <img src="<?php echo e($me && $me['avatar'] ? 'uploads/' . e($me['avatar']) : 'https://via.placeholder.com/140'); ?>" class="avatar-lg me-3" alt="">
        <div>
          <h5 class="mb-0"><?php echo e($me['name'] ?? 'Пользователь'); ?></h5>
          <div class="small opacity-75"><?php echo e($me['email'] ?? '—'); ?></div>
          <a href="users_edit.php?id=<?php echo e($me['id']); ?>" class="btn btn-outline-light btn-sm mt-2">Edit profile</a>
        </div>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <h6 class="mb-3">Quick actions</h6>
        <a href="users_create.php" class="btn btn-primary w-100 mb-2">Create user</a>
        <a href="logout.php" class="btn btn-outline-danger w-100">Logout</a>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/inc/footer.php'; ?>

