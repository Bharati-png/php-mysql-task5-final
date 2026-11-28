<?php
require 'init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $_SESSION = [];
    session_destroy();
    session_start();
    session_regenerate_id(true);
    flash_set('success', 'You have been logged out.');
    header('Location: login.php');
    exit;
}
header('Location: index.php');
exit;