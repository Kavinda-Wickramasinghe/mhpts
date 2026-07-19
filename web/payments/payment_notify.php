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

    if ($local_md5 === $md5sig && $status_code == 2) {
        $conn = dbconnect();
        
        // Update booking to Confirmed
        $stmt = $conn->prepare("UPDATE bookings SET status = 'Confirmed' WHERE id = ?");
        $stmt->execute([$order_id]);

        // Optional: Log payment
        error_log("Payment Success - Booking ID: $order_id");
    }
}

// Always return 200 OK to PayHere
http_response_code(200);
?>
