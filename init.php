<?php
/**
 * init.php - System Initialization
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once 'config.php';
include_once 'function.php';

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