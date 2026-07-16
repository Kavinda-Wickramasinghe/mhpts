<?php
/**
 * MHPTS - Configuration File
 * Mental Health Support and Progress Tracking System
 */

define('APP_NAME', 'MHPTS');
define('APP_VERSION', '1.0');
// Development / Production Mode
// Set environment early so URL selection below uses the correct branch
if (!defined('ENV')) {
    define('ENV', 'development');   // Change to 'production' when live
}

if (!function_exists('mhpts_request_scheme')) {
    function mhpts_request_scheme() {
        if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            return 'https';
        }

        return 'http';
    }
}

if (!function_exists('mhpts_request_host')) {
    function mhpts_request_host() {
        $host = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost');

        return preg_replace('/:\\d+$/', '', $host);
    }
}

$requestScheme = mhpts_request_scheme();
$requestHost = mhpts_request_host();

// Base URLs
// Defaults: in development we serve the public site and system on separate ports.
if (!defined('WEB_URL')) {
    if (getenv('DEV_WEB_PORT')) {
        define('WEB_URL', $requestScheme . '://' . $requestHost . ':' . getenv('DEV_WEB_PORT') . '/');
    } elseif (defined('ENV') && ENV === 'development') {
        define('WEB_URL', $requestScheme . '://' . $requestHost . ':8000/');
    } else {
        define('WEB_URL', $requestScheme . '://' . $requestHost . '/mhpts/mhpts_fixed/web/');
    }
}

if (!defined('SYS_URL')) {
    if (getenv('DEV_SYS_PORT')) {
        define('SYS_URL', $requestScheme . '://' . $requestHost . ':' . getenv('DEV_SYS_PORT') . '/');
    } elseif (defined('ENV') && ENV === 'development') {
        define('SYS_URL', $requestScheme . '://' . $requestHost . ':8001/');
    } else {
        define('SYS_URL', $requestScheme . '://' . $requestHost . '/mhpts/mhpts_fixed/system/');
    }
}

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

// (ENV is defined near the top of this file)

// Helper function to get full URL
function base_url($path = '') {
    return WEB_URL . ltrim($path, '/');
}

// Helper function to get system URL
function sys_url($path = '') {
    return SYS_URL . ltrim($path, '/');
}
?>