<?php
require 'config.php';
require_login();

$errors = [];
$title = '';
$content = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === '') $errors[] = 'Title is required.';
    if (strlen($title) > 255) $errors[] = 'Title must be 255 chars or less.';
    if ($content === '') $errors[] = 'Content is required.';

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO posts (title, content, user_id) VALUES (:t, :c, :uid)');
        $stmt->execute([':t' => $title, ':c' => $content, ':uid' => current_user_id()]);
        header('Location: index.php');
        exit;
    }
}

require 'header.php';
?>

<h1>Create Post</h1>
<?php if ($errors): ?><div class="alert alert-danger"><ul><?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul></div><?php endif; ?>

<form method="post" onsubmit="return validatePost()">
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input class="form-control" name="title" id="title" value="<?=htmlspecialchars($title)?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Content</label>
    <textarea class="form-control" name="content" id="content" rows="8" required><?=htmlspecialchars($content)?></textarea>
  </div>
  <button class="btn btn-primary">Create</button>
</form>

<script>
function validatePost() {
    const t = document.getElementById('title').value.trim();
    const c = document.getElementById('content').value.trim();
    if (t.length === 0) { alert('Title required'); return false; }
    if (t.length > 255) { alert('Title must be 255 characters or less'); return false; }
    if (c.length === 0) { alert('Content required'); return false; }
    return true;
}
</script>

<?php require 'footer.php'; ?>
