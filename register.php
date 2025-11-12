<?php
// register.php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        flash('error','Неверный CSRF токен.');
        redirect('register.php');
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        flash('error', 'Заполните все поля.');
        redirect('register.php');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Неправильный email.');
        redirect('register.php');
    }
    if ($password !== $password_confirm) {
        flash('error', 'Пароли не совпадают.');
        redirect('register.php');
    }

    // email unique
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        flash('error', 'Пользователь с таким email уже существует.');
        redirect('register.php');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $hash]);

    flash('success', 'Регистрация прошла успешно. Войдите в систему.');
    redirect('login.php');
}
?>
<div class="row justify-content-center">
  <div class="col-md-7 col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="card-title mb-3">Регистрация</h3>
        <form method="post" novalidate>
          <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
          <div class="mb-3">
            <label class="form-label">Имя</label>
            <input name="name" required class="form-control" value="<?php echo e($_POST['name'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" required class="form-control" value="<?php echo e($_POST['email'] ?? '') ?>">
          </div>
          <div class="mb-3 row">
            <div class="col">
              <label class="form-label">Пароль</label>
              <input name="password" type="password" required class="form-control">
            </div>
            <div class="col">
              <label class="form-label">Подтвердите</label>
              <input name="password_confirm" type="password" required class="form-control">
            </div>
          </div>
          <div class="d-grid">
            <button class="btn btn-primary">Зарегистрироваться</button>
          </div>
        </form>
      </div>
    </div>
    <p class="text-center mt-3">Уже есть аккаунт? <a href="login.php">Войти</a></p>
  </div>
</div>
<?php require_once __DIR__ . '/inc/footer.php'; ?>

