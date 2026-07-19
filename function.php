<?php
/**
 * MHPTS - Helper Functions
 * Mental Health Support and Progress Tracking System
 */

ob_start();

/**
 * Clean user input to prevent XSS and unnecessary spaces
 */
function data_clean($input = null) {
    if ($input === null) return '';
    return htmlspecialchars(stripslashes(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Safe echo for user-supplied data (prevents stored XSS)
 */
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Database Connection (using PDO)
 */
function dbconnect() {
    // Use configuration constants from config.php
    $servername = defined('DB_HOST') ? DB_HOST : '127.0.0.1';
    $dbname     = defined('DB_NAME') ? DB_NAME : 'mhpts_fixed';
    $username   = defined('DB_USER') ? DB_USER : 'root';
    $password   = defined('DB_PASS') ? DB_PASS : '';
    $charset    = 'utf8mb4';

    // Prefer TCP/IP by using 127.0.0.1 when DB_HOST is localhost
    if ($servername === 'localhost') {
        $servername = '127.0.0.1';
    }

    $dsn = "mysql:host={$servername};dbname={$dbname};charset={$charset}";

    try {
        $pdo = new PDO($dsn, $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        die("Database Connection Failed: " . $e->getMessage());
    }
}

// Backwards-compatible alias (some files use camelCase)
if (!function_exists('dbConnect')) {
    function dbConnect() {
        return dbconnect();
    }
}

/**
 * Redirect to login if user is not logged in (for system pages)
 */
function requireLogin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['user_id'])) {
        header("Location: " . WEB_URL . "login.php");
        exit;
    }
}

/**
 * Check if current user has permission for a specific module
 */
function hasPermission($module_url) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $userId = $_SESSION['admin_user_id'] ?? $_SESSION['user_id'] ?? null;
    if (!$userId) {
        return false;
    }

    $conn = dbconnect();
    $user_id = $userId;

    // Get user's role
    $stmt = $conn->prepare("SELECT role_id FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $role_id = $stmt->fetchColumn();

    if (!$role_id) {
        return false;
    }

    // Check permission
    $stmt = $conn->prepare("
        SELECT COUNT(*) 
        FROM role_permissions rp
        JOIN modules m ON m.id = rp.module_id
        WHERE rp.role_id = ? 
        AND (m.url = ? OR m.module_url = ?)
    ");

    $stmt->execute([$role_id, $module_url, $module_url]);
    return $stmt->fetchColumn() > 0;
}

function csrf_token() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf() {
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Invalid or expired request token.');
    }
}

function isAdmin() {
    if (!empty($_SESSION['is_system_admin'])) return true;
    $roleName = $_SESSION['admin_role'] ?? $_SESSION['role_name'] ?? '';
    if (strcasecmp((string)$roleName, 'Admin') === 0) return true;
    return (int)($_SESSION['admin_role_id'] ?? $_SESSION['role_id'] ?? 0) === 1;
}

function requireAdminPermission($url) {
    if (!isAdmin() && !hasPermission($url)) {
        http_response_code(403);
        exit('You do not have permission to access this page.');
    }
}

/**
 * Check if user has a specific role
 */
function hasRole($role_name) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['role_id']) || !isset($_SESSION['role_name'])) {
        return false;
    }

    return strtolower($_SESSION['role_name']) === strtolower($role_name);
}

/**
 * Redirect with message (success or error)
 */
function redirect($url, $message = '', $type = 'success') {
    if ($message) {
        $_SESSION['flash'] = [
            'message' => $message,
            'type'    => $type
        ];
    }
    header("Location: $url");
    exit;
}
?>
