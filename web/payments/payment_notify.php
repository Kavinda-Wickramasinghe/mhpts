<?php
/**
 * payment_notify.php - PayHere Server Notification (Webhook)
 * This file is called by PayHere automatically
 */

include __DIR__ . '/../../init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $merchant_id     = $_POST['merchant_id'] ?? '';
    $order_id        = $_POST['order_id'] ?? '';
    $payhere_amount  = $_POST['payhere_amount'] ?? '';
    $payhere_currency = $_POST['payhere_currency'] ?? '';
    $status_code     = $_POST['status_code'] ?? '';   // 2 = success
    $md5sig          = $_POST['md5sig'] ?? '';

    $merchant_secret = "MTgwMTQ2MTUxMzM0NTI5MzAwNzIzOTkwMTA4MTY1NDIxODc4MjIzNg==";

    // Verify Signature
    $local_md5 = strtoupper(md5(
        $merchant_id . 
        $order_id . 
        $payhere_amount . 
        $payhere_currency . 
        $status_code . 
        strtoupper(md5($merchant_secret))
    ));

    if (hash_equals($local_md5, strtoupper($md5sig)) && $status_code == 2 && $merchant_id === '1235924') {
        $conn = dbconnect();
        $stmt = $conn->prepare('SELECT b.id,s.price FROM bookings b JOIN services s ON s.id=b.service_id WHERE b.id=?');
        $stmt->execute([(int)$order_id]);
        $booking = $stmt->fetch();
        $expectedAmount = $booking ? number_format((float)$booking['price'], 2, '.', '') : '';
        if ($booking && $payhere_currency === 'LKR' && hash_equals($expectedAmount, number_format((float)$payhere_amount, 2, '.', ''))) {
            $stmt = $conn->prepare("UPDATE bookings SET status = 'Confirmed' WHERE id = ? AND status = 'Pending'");
            $stmt->execute([(int)$order_id]);
            error_log("Payment Success - Booking ID: $order_id");
        }
    }
}

// Always return 200 OK to PayHere
http_response_code(200);
?>
