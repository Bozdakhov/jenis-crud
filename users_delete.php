<?php
// users_delete.php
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

// нельзя удалить самого себя (опционально)
// if (current_user_id() == $id) { flash('error','Нельзя удалить собственного аккаунта.'); redirect('dashboard.php'); }

$stmt = $pdo->prepare("SELECT avatar FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) {
    flash('error','Пользователь не найден.');
    redirect('dashboard.php');
}

// удаляем запись
$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$id]);

// удаляем аватар файл
if (!empty($user['avatar'])) {
    $path = __DIR__ . '/uploads/' . basename($user['avatar']);
    if (is_file($path)) @unlink($path);
}

flash('success','Пользователь удалён.');
redirect('dashboard.php');

