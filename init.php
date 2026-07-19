<?php
/**
 * init.php - System Initialization
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Normalize older session keys to the current naming convention
if (isset($_SESSION['USER_ID']) && !isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = $_SESSION['USER_ID'];
}
if (isset($_SESSION['USER_NAME']) && !isset($_SESSION['first_name'])) {
    $_SESSION['first_name'] = $_SESSION['USER_NAME'];
}
if (isset($_SESSION['USER_EMAIL']) && !isset($_SESSION['email'])) {
    $_SESSION['email'] = $_SESSION['USER_EMAIL'];
}

include_once __DIR__ . '/config.php';
include_once __DIR__ . '/function.php';

// Set Timezone
date_default_timezone_set('Asia/Colombo');

// Basic Security Headers
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");

// Flash Message Helper
function flash_message() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $class = ($f['type'] === 'success') ? 'alert-success' : 'alert-danger';
        echo "<div class='alert $class'>{$f['message']}</div>";
    }
}

// Auto-display flash message
flash_message();
?>
