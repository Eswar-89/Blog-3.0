<?php
require 'config.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare('SELECT user_id FROM posts WHERE id = :id');
$stmt->execute([':id' => $id]);
$post = $stmt->fetch();
if (!$post) { header('Location: index.php'); exit; }

if ($post['user_id'] != current_user_id() && !is_admin()) {
    die('Access denied: you are not allowed to delete this post.');
}

$del = $pdo->prepare('DELETE FROM posts WHERE id = :id');
$del->execute([':id' => $id]);
header('Location: index.php');
exit;
