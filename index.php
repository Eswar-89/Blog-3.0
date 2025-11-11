<?php
require 'config.php';
require 'header.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Pagination
$limit = 5;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Count total (with search)
$countSql = "SELECT COUNT(*) FROM posts p JOIN users u ON p.user_id = u.id";
$countParams = [];
if ($search !== '') {
    $countSql .= " WHERE p.title LIKE :search OR p.content LIKE :search";
    $countParams[':search'] = "%$search%";
}
$countStmt = $pdo->prepare($countSql);
foreach ($countParams as $k => $v) $countStmt->bindValue($k, $v, PDO::PARAM_STR);
$countStmt->execute();
$totalPosts = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalPosts / $limit));

// Fetch posts (search + pagination)
$sql = "SELECT p.id, p.title, p.content, p.created_at, u.username, p.user_id
        FROM posts p JOIN users u ON p.user_id = u.id";
$params = [];
if ($search !== '') {
    $sql .= " WHERE p.title LIKE :search OR p.content LIKE :search";
    $params[':search'] = "%$search%";
}
$sql .= " ORDER BY p.created_at DESC LIMIT :offset, :limit";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) { $stmt->bindValue($k, $v, PDO::PARAM_STR); }
$stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
$stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">All Posts</h1>
    <form class="d-flex" method="GET" action="index.php" role="search">
        <input class="form-control me-2" type="search" name="search" placeholder="Search posts..." value="<?=htmlspecialchars($search)?>">
        <button class="btn btn-outline-success" type="submit">Search</button>
    </form>
</div>

<?php if (empty($posts)): ?>
  <div class="alert alert-info">No posts found.</div>
<?php else: ?>
  <?php foreach ($posts as $post): ?>
    <div class="card mb-3 shadow-sm">
      <div class="card-body">
        <h5 class="card-title"><?=htmlspecialchars($post['title'])?></h5>
        <h6 class="card-subtitle mb-2 text-muted">by <?=htmlspecialchars($post['username'])?> on <?=htmlspecialchars($post['created_at'])?></h6>
        <p class="card-text"><?=nl2br(htmlspecialchars($post['content']))?></p>
        <?php if (!empty($_SESSION['user_id']) && ($_SESSION['user_id'] == $post['user_id'] || is_admin())): ?>
          <a class="btn btn-sm btn-outline-primary" href="edit_post.php?id=<?=$post['id']?>">Edit</a>
          <a class="btn btn-sm btn-outline-danger" href="delete_post.php?id=<?=$post['id']?>" onclick="return confirm('Delete this post?');">Delete</a>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
<nav aria-label="Page navigation">
  <ul class="pagination">
    <li class="page-item <?php if($page<=1) echo 'disabled'; ?>">
      <a class="page-link" href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>">Previous</a>
    </li>

    <?php
    $start = max(1, $page - 2);
    $end = min($totalPages, $page + 2);
    if ($start > 1) {
        echo '<li class="page-item"><a class="page-link" href="?page=1&search='.urlencode($search).'">1</a></li>';
        if ($start > 2) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
    }
    for ($i = $start; $i <= $end; $i++): ?>
      <li class="page-item <?php if($i==$page) echo 'active'; ?>">
        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
      </li>
    <?php endfor;
    if ($end < $totalPages) {
        if ($end < $totalPages - 1) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
        echo '<li class="page-item"><a class="page-link" href="?page='. $totalPages .'&search='.urlencode($search).'">'. $totalPages .'</a></li>';
    }
    ?>

    <li class="page-item <?php if($page>=$totalPages) echo 'disabled'; ?>">
      <a class="page-link" href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>">Next</a>
    </li>
  </ul>
</nav>
<?php endif; ?>

<?php require 'footer.php'; ?>
