<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Secure Blog</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="styles.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom mb-4 shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index.php">Secure Blog</a>
    <div>
      <?php if (!empty($_SESSION['user_id'])): ?>
        <span class="me-2">Hello, <?=htmlspecialchars($_SESSION['username'])?></span>
        <a class="btn btn-outline-secondary btn-sm" href="create_post.php">New Post</a>
        <?php if (is_admin()): ?>
          <a class="btn btn-outline-info btn-sm ms-2" href="create_admin.php">Create Admin</a>
        <?php endif; ?>
        <a class="btn btn-outline-danger btn-sm ms-2" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="btn btn-outline-primary btn-sm" href="login.php">Login</a>
        <a class="btn btn-outline-success btn-sm ms-2" href="register.php">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container">
