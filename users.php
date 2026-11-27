<?php
require 'init.php';
require_role(['admin']);

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $role = $_POST['role'] ?? '';

    if (!in_array($role, ['admin', 'editor'], true)) {
        $error = 'Invalid role.';
    } elseif ($id === (int)$_SESSION['user_id']) {
        $error = 'You cannot change your own role.';
    } else {
        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->execute([$role, $id]);
        $message = 'Role updated.';
    }
}

$users = $pdo->query("SELECT id, username, role FROM users ORDER BY id")->fetchAll();
include 'header.php';
?>
<h1 class="h3 mb-3">Manage Users</h1>
<?php if ($message): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

<div class="table-responsive card card-body shadow-sm">
    <table class="table align-middle mb-0">
        <thead>
            <tr><th>ID</th><th>Username</th><th>Role</th><th>Change role</th></tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int)$u['id'] ?></td>
                <td><?= h($u['username']) ?></td>
                <td><span class="badge bg-secondary"><?= h($u['role']) ?></span></td>
                <td>
                    <?php if ((int)$u['id'] === (int)$_SESSION['user_id']): ?>
                        <span class="text-muted small">This is you</span>
                    <?php else: ?>
                        <form method="post" class="d-flex gap-2">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                            <select name="role" class="form-select form-select-sm" style="max-width:140px">
                                <option value="editor" <?= $u['role'] === 'editor' ? 'selected' : '' ?>>editor</option>
                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                            </select>
                            <button class="btn btn-sm btn-primary">Save</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>