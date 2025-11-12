<?php
// login.php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        flash('error','Неверный CSRF токен.');
        redirect('login.php');
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        flash('error', 'Заполните все поля.');
        redirect('login.php');
    }

    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        flash('error', 'Неверный email или пароль.');
        redirect('login.php');
    }

    // авторизация
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    flash('success', 'Успешный вход.');
    redirect('dashboard.php');
}
?>
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-3">Вход</h3>
        <form method="post" novalidate>
          <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" value="<?php echo e($_POST['email'] ?? '') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Пароль</label>
            <input name="password" type="password" class="form-control" required>
          </div>
          <div class="d-grid">
            <button class="btn btn-primary">Войти</button>
          </div>
        </form>
      </div>
    </div>
    <p class="text-center mt-3">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
  </div>
</div>
<?php require_once __DIR__ . '/inc/footer.php'; ?>

