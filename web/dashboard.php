<?php
include __DIR__ . '/../init.php'; requireLogin();
if ((int)($_SESSION['role_id'] ?? 0) === 2) {
    header('Location: ' . WEB_URL . 'counselor/dashboard.php');
} elseif ((int)($_SESSION['role_id'] ?? 0) === 4) {
    header('Location: ' . WEB_URL . 'client/dashboard.php');
} else {
    header('Location: ' . WEB_URL . 'index.php');
}
exit;
