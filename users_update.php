<?php
// users_update.php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}
if (!csrf_check($_POST['csrf'] ?? '')) {
    flash('error','Неверный CSRF токен.');
    redirect('dashboard.php');
}

$id = (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($name === '' || $email === '') {
    flash('error','Заполните обязательные поля.');
    redirect("users_edit.php?id={$id}");
}

// проверим пользователя существует
$stmt = $pdo->prepare("SELECT id, avatar, email FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) {
    flash('error','Пользователь не найден.');
    redirect('dashboard.php');
}

// проверка email уникальности (если изменён)
if ($email !== $user['email']) {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->execute([$email, $id]);
    if ($stmt->fetch()) {
        flash('error','Email уже используется другим пользователем.');
        redirect("users_edit.php?id={$id}");
    }
}

$avatarName = $user['avatar'];
try {
    $avatarName = handle_avatar_upload($_FILES['avatar'] ?? [], $user['avatar']);
} catch (RuntimeException $e) {
    flash('error', $e->getMessage());
    redirect("users_edit.php?id={$id}");
}

if ($password !== '') {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ?, avatar = ? WHERE id = ?");
    $stmt->execute([$name, $email, $hash, $avatarName, $id]);
} else {
    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, avatar = ? WHERE id = ?");
    $stmt->execute([$name, $email, $avatarName, $id]);
}

flash('success','Пользователь обновлён.');
redirect('dashboard.php');

