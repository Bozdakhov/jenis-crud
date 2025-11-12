<?php
// logout.php
require_once __DIR__ . '/inc/functions.php';
session_start();
$_SESSION = [];
session_destroy();
flash('success', 'Вы вышли из системы.');
redirect('login.php');

