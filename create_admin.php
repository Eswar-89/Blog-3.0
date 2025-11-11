<?php
// create_admin.php - run once to create an admin, then delete this file
require 'config.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || strlen($password) < 6) {
        $msg = 'Invalid input.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :u');
        $stmt->execute([':u' => $username]);
        if ($stmt->fetch()) {
            $msg = 'User exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare('INSERT INTO users (username, password, role) VALUES (:u, :p, :r)');
            $ins->execute([':u' => $username, ':p' => $hash, ':r' => 'admin']);
            $msg = 'Admin created. Delete this file for security.';
        }
    }
}

require 'header.php';
?>
<h1>Create Admin</h1>
<?php if ($msg): ?><div class="alert alert-info"><?=htmlspecialchars($msg)?></div><?php endif; ?>
<form method="post">
  <div class="mb-3">
    <label class="form-label">Admin username</label>
    <input class="form-control" name="username" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Password (min 6 chars)</label>
    <input class="form-control" name="password" type="password" required>
  </div>
  <button class="btn btn-danger">Create Admin</button>
</form>
<?php require 'footer.php'; ?>
