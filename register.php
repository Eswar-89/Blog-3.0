<?php
require 'config.php';

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Server-side validation
    if ($username === '') $errors[] = 'Username is required.';
    if (strlen($username) < 3) $errors[] = 'Username must be at least 3 characters.';
    if ($password === '') $errors[] = 'Password is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $password_confirm) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        // Check username uniqueness
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :u');
        $stmt->execute([':u' => $username]);
        if ($stmt->fetch()) {
            $errors[] = 'Username already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare('INSERT INTO users (username, password, role) VALUES (:u, :p, :r)');
            $ins->execute([':u' => $username, ':p' => $hash, ':r' => 'editor']);
            header('Location: login.php');
            exit;
        }
    }
}

require 'header.php';
?>

<h1>Register</h1>

<?php if ($errors): ?>
  <div class="alert alert-danger">
    <ul>
    <?php foreach ($errors as $e): ?><li><?=htmlspecialchars($e)?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" onsubmit="return validateRegister()">
  <div class="mb-3">
    <label class="form-label">Username</label>
    <input class="form-control" name="username" id="username" value="<?=htmlspecialchars($username)?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input class="form-control" name="password" id="password" type="password" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input class="form-control" name="password_confirm" id="password_confirm" type="password" required>
  </div>
  <button class="btn btn-primary">Register</button>
</form>

<script>
function validateRegister() {
    const u = document.getElementById('username').value.trim();
    const p = document.getElementById('password').value;
    const pc = document.getElementById('password_confirm').value;
    if (u.length < 3) { alert('Username must be at least 3 characters.'); return false; }
    if (p.length < 6) { alert('Password must be at least 6 characters.'); return false; }
    if (p !== pc) { alert('Passwords do not match.'); return false; }
    return true;
}
</script>

<?php require 'footer.php'; ?>
