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
        $forwardedProto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '';
        if ($forwardedProto !== '') {
            return strtolower(trim(explode(',', $forwardedProto)[0])) === 'https' ? 'https' : 'http';
        }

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
$requestAuthority = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost');

if (getenv('DEV_APP_PORT')) {
    $requestAuthority = $requestHost . ':' . getenv('DEV_APP_PORT');
}

if (!defined('APP_URL')) {
    define('APP_URL', $requestScheme . '://' . $requestAuthority . '/');
}

// Base URLs
// Public and admin applications share one host/port. The router maps the public
// application to / and the administration application to /system/.
if (!defined('WEB_URL')) {
    define('WEB_URL', APP_URL);
}

if (!defined('SYS_URL')) {
    define('SYS_URL', APP_URL . 'system/');
}

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', getenv('MHPTS_DB_USER') ?: 'mhpts');
define('DB_PASS', getenv('MHPTS_DB_PASS') ?: 'mhpts_local_dev');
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
