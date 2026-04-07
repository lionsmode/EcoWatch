<?php
require_once __DIR__ . '/../includes/config.php';

if (isset($_COOKIE['remember_token'])) {
    $stmt = db()->prepare("DELETE FROM user_sessions WHERE session_token = ?");
    $stmt->execute([$_COOKIE['remember_token']]);
    setcookie('remember_token', '', time() - 3600, '/');
}

$_SESSION = array();
session_destroy();

header("Location: " . SITE_URL . "index.php");
exit();
?>