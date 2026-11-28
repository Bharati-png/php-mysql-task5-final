<?php
require 'init.php';
require_role(['admin', 'editor']);

$error = '';
$title = '';
$content = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if (mb_strlen($title) < 3 || mb_strlen($title) > 255) {
        $error = 'Title must be 3 to 255 characters.';
    } elseif (mb_strlen($content) < 10 || mb_strlen($content) > 5000) {
        $error = 'Content must be 10 to 5000 characters.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)");
        $stmt->execute([$title, $content, $_SESSION['user_id']]);
        flash_set('success', 'Post published.');
        header('Location: index.php');
        exit;
    }
}
include 'header.php';
?>
<h1 class="h3 mb-3">New Post</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

<form method="post" class="card card-body shadow-sm needs-validation" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required minlength="3" maxlength="255"
               value="<?= h($title) ?>">
        <div class="invalid-feedback">Title must be 3 to 255 characters.</div>
    </div>
    <div class="mb-3">
        <label class="form-label">Content</label>
        <textarea name="content" rows="7" class="form-control" required minlength="10" maxlength="5000"><?= h($content) ?></textarea>
        <div class="invalid-feedback">Content must be 10 to 5000 characters.</div>
    </div>
    <div>
        <button class="btn btn-primary">Publish</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </div>
</form>

<?php include 'footer.php'; ?>