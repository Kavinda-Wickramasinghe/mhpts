<?php
/**
 * payment_cancel.php - User cancelled the payment
 */

include __DIR__ . '/../../init.php';
requireLogin();

$_SESSION['flash'] = [
    'message' => 'Payment was cancelled. You can try again later.',
    'type' => 'warning'
];

header('Location: ' . WEB_URL . 'dashboard.php');
exit;
?>
