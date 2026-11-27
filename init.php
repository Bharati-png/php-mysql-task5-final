<?php
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
require_once __DIR__ . '/db.php';

function h($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function current_role() {
    return $_SESSION['role'] ?? null;
}

function has_role(array $roles) {
    return in_array(current_role(), $roles, true);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_role(array $roles) {
    require_login();
    if (!has_role($roles)) {
        http_response_code(403);
        include __DIR__ . '/header.php';
        echo '<div class="alert alert-danger"><h1 class="h4">403 - Access denied</h1>'
           . '<p>You do not have permission to open this page.</p>'
           . '<a href="index.php" class="btn btn-secondary">Back to home</a></div>';
        include __DIR__ . '/footer.php';
        exit;
    }
}

function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">';
}

function verify_csrf() {
    $token = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(400);
        die('Invalid request (CSRF check failed). Go back, refresh the page and try again.');
    }
}