<?php
/**
 * payment_cancel.php - User cancelled the payment
 */

include '../init.php';
requireLogin();

$_SESSION['flash'] = [
    'message' => 'Payment was cancelled. You can try again later.',
    'type' => 'warning'
];

header("Location: ../dashboard.php");
exit;
?>