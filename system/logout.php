<?php
// The project's own design doc lists logout.php as part of the module,
// but it never existed - there was no way to log out from the UI at all.
include '../init.php';

$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

header("Location: " . SYS_URL . "login.php");
exit;
