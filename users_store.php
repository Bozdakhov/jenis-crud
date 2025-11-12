<?php
// users_store.php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('users_create.php');
}
if (!csrf_check($_POST['csrf'] ?? '')) {
    flash('error','Неверный CSRF токен.');
    redirect('users_create.php');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($name === '' || $email === '' || $password === '') {
    flash('error','Заполните все обязательные поля.');
    redirect('users_create.php');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('error','Неверный email.');
    redirect('users_create.php');
}

// check email unique
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    flash('error','Email уже занят.');
    redirect('users_create.php');
}

$avatarName = null;
try {
    $avatarName = handle_avatar_upload($_FILES['avatar'] ?? [], null);
} catch (RuntimeException $e) {
    flash('error', $e->getMessage());
    redirect('users_create.php');
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (name, email, password, avatar) VALUES (?, ?, ?, ?)");
$stmt->execute([$name, $email, $hash, $avatarName]);

flash('success','Пользователь создан.');
redirect('dashboard.php');

