<?php
/**
 * Admin System Initialization
 * Handle session, auth, and setup
 */
ob_start();
session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../function.php';

// Check if user is logged in (except on login page)
$current_page = basename($_SERVER['PHP_SELF']);
if ($current_page !== 'login.php' && !isset($_SESSION['admin_user_id'])) {
    header('Location: ' . SYS_URL . 'login.php');
    exit;
}

// Get current user if logged in
$admin_user = null;
if (isset($_SESSION['admin_user_id'])) {
    $conn = dbConnect();
    $stmt = $conn->prepare("SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.id = ?");
    $stmt->execute([$_SESSION['admin_user_id']]);
    $admin_user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$admin_user || ($admin_user['status'] ?? 'Active') !== 'Active') {
        session_unset();
        session_destroy();
        header('Location: ' . SYS_URL . 'login.php');
        exit;
    }
}
?>
