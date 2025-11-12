<?php
// inc/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
$config = require __DIR__ . '/config.php';
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>jenis CRUD</title>
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { padding-top: 70px; background: #f8f9fa; }
    .avatar-sm { width:48px; height:48px; object-fit:cover; border-radius:6px; }
    .avatar-lg { width:140px; height:140px; object-fit:cover; border-radius:12px; }
    .card-hero { background: linear-gradient(135deg, #6f42c1 0%, #0d6efd 100%); color:white; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">jenis CRUD</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto">
        <?php if (!empty($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="users_create.php">Create user</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <?php
    // flash
    $flashes = flash();
    foreach ($flashes as $k => $v) {
        echo '<div class="alert alert-' . ($k === 'error' ? 'danger' : 'success') . ' alert-dismissible fade show" role="alert">';
        echo e($v);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
  ?>

