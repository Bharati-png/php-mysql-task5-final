<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f8; }
        .navbar-custom { background: #1f6f64; }
        .post-content { white-space: pre-line; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">My Blog</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <?php if (has_role(['admin', 'editor'])): ?>
                    <li class="nav-item"><a class="nav-link" href="create.php">New Post</a></li>
                <?php endif; ?>
                <?php if (has_role(['admin'])): ?>
                    <li class="nav-item"><a class="nav-link" href="users.php">Users</a></li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav align-items-md-center">
                <?php if (is_logged_in()): ?>
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            Hello, <?= h($_SESSION['username']) ?>
                            <span class="badge bg-light text-dark"><?= h(current_role()) ?></span>
                        </span>
                    </li>
                    <li class="nav-item">
                        <form method="post" action="logout.php" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="nav-link bg-transparent border-0">Logout</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container my-4" style="max-width: 800px;">
<?php $flash = flash_get(); ?>
<?php if ($flash): ?>
    <div class="alert alert-<?= h($flash['type']) ?> alert-dismissible fade show" role="alert">
        <?= h($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>