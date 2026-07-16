<?php
/**
 * MHPTS - Configuration File
 * Mental Health Support and Progress Tracking System
 */

define('APP_NAME', 'MHPTS');
define('APP_VERSION', '1.0');

// Base URLs
define('WEB_URL', 'http://localhost/mhpts/mhpts_fixed/web/');     // Public website
define('SYS_URL', 'http://localhost/mhpts/mhpts_fixed/system/');  // Admin / System files  

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mhpts_fixed');   // Make sure this matches your database name

// Error Reporting (Change to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);   // Set to 0 in production

// Timezone
date_default_timezone_set('Asia/Colombo');


// Security Constants
define('SALT', 'your_random_salt_here_change_in_production'); // Used for additional hashing if needed

// File Upload Settings
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'pdf']);

// Email Settings (for future use)
define('MAIL_FROM', 'no-reply@mhpts.com');
define('MAIL_FROM_NAME', 'MHPTS Support');

// Development / Production Mode
define('ENV', 'development');   // Change to 'production' when live

// Helper function to get full URL
function base_url($path = '') {
    return WEB_URL . ltrim($path, '/');
}

// Helper function to get system URL
function sys_url($path = '') {
    return SYS_URL . ltrim($path, '/');
}
?>