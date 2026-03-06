<?php
// Auth helper - require login and set role vars
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function require_login() {
    if (empty($_SESSION['user_id']) || !isset($_SESSION['role'])) {
        header('Location: login.php');
        exit;
    }
}
$auth_logged_in = !empty($_SESSION['user_id']) && isset($_SESSION['role']);
$auth_user_id = (int)($_SESSION['user_id'] ?? 0);
$auth_username = $_SESSION['username'] ?? '';
$auth_role = $_SESSION['role'] ?? '';
$auth_role_id = isset($_SESSION['role_id']) ? (int)$_SESSION['role_id'] : null;
?>
