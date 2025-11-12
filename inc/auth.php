<?php
// inc/auth.php
require_once __DIR__ . '/functions.php';
function is_logged_in() {
    return !empty($_SESSION['user_id']);
}
function require_login() {
    if (!is_logged_in()) {
        flash('error', 'Требуется вход в систему.');
        redirect('login.php');
    }
}
function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

