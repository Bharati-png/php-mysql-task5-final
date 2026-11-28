<?php
require 'init.php';

$perPage = 5;
$search = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));

$where = '';
$params = [];
if ($search !== '') {
    $where = "WHERE p.title LIKE :q1 OR p.content LIKE :q2";
    $like = '%' . $search . '%';
    $params = [':q1' => $like, ':q2' => $like];
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM posts p $where");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();

$totalPages = max(1, (int)ceil($total / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare(
    "SELECT p.id, p.title, p.content, p.created_at, u.username AS author
     FROM posts p LEFT JOIN users u ON u.id = p.user_id $where
     ORDER BY p.created_at DESC, p.id DESC LIMIT :limit OFFSET :offset"
);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();

$from = $total > 0 ? $offset + 1 : 0;
$to = min($offset + $perPage, $total);

function page_url($p, $search) {
    return 'index.php?' . http_build_query(['q' => $search, 'page' => $p]);
}

include 'header.php';
?>
<h1 class="h3 mb-3">All Posts</h1>

<form method="get" action="index.php" class="input-group mb-3">
    <input type="text" name="q" class="form-control" placeholder="Search by title or content"
           value="<?= h($search) ?>">
    <button class="btn btn-primary">Search</button>
    <?php if ($search !== ''): ?>
        <a href="index.php" class="btn btn-outline-secondary">Clear</a>
    <?php endif; ?>
</form>

<p class="text-muted small">
    Showing <?= $from ?>-<?= $to ?> of <?= $total ?> post(s)<?php if ($search !== ''): ?>
    for "<?= h($search) ?>"<?php endif; ?>
</p>

<?php if (!$posts): ?>
    <div class="alert alert-info">No posts found.</div>
<?php endif; ?>

<?php foreach ($posts as $p): ?>
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h2 class="h4 card-title"><?= h($p['title']) ?></h2>
            <p class="text-muted small mb-2">
                Posted on <?= h($p['created_at']) ?> by <?= h($p['author'] ?? 'unknown') ?>
            </p>
            <p class="post-content"><?= h($p['content']) ?></p>
            <?php if (has_role(['admin', 'editor'])): ?>
                <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= (int)$p['id'] ?>">Edit</a>
            <?php endif; ?>
            <?php if (has_role(['admin'])): ?>
                <form method="post" action="delete.php" class="d-inline"
                      onsubmit="return confirm('Delete this post?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>

<?php if ($totalPages > 1): ?>
    <nav>
        <ul class="pagination justify-content-center">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= h(page_url($page - 1, $search)) ?>">Previous</a>
            </li>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= h(page_url($i, $search)) ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= h(page_url($page + 1, $search)) ?>">Next</a>
            </li>
        </ul>
    </nav>
<?php endif; ?>

<?php include 'footer.php'; ?>