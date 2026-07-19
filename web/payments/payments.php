<?php
/**
 * payments.php - Payment Page for MHPTS
 */

include __DIR__ . '/../../init.php';
requireLogin();  // Only logged-in users can access

$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;

if ($booking_id <= 0) {
    $_SESSION['flash'] = ['message' => 'Invalid Booking ID', 'type' => 'danger'];
    header('Location: ' . WEB_URL . 'book-session.php');
    exit;
}

$conn = dbconnect();

// Fetch Booking Details
$stmt = $conn->prepare("
    SELECT b.*, 
           cu.first_name AS client_name,
           cu.email AS client_email,
           c.mobile AS client_phone,
           c.address,
           cou.first_name AS counselor_name,
           s.service_name,
           s.price
    FROM bookings b
    JOIN clients c ON b.client_id = c.id
    JOIN users cu ON cu.id = c.user_id
    JOIN counselors co ON b.counselor_id = co.id
    JOIN users cou ON cou.id = co.user_id
    JOIN services s ON b.service_id = s.id
    WHERE b.id = ? AND c.user_id = ?
");

$stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $stmt->fetch();

if (!$booking) {
    $_SESSION['flash'] = ['message' => 'Booking not found or access denied.', 'type' => 'danger'];
    header('Location: ' . WEB_URL . 'dashboard.php');
    exit;
}

// PayHere Sandbox Credentials
$merchant_id     = "1235924";                    // Your Merchant ID
$merchant_secret = "MTgwMTQ2MTUxMzM0NTI5MzAwNzIzOTkwMTA4MTY1NDIxODc4MjIzNg=="; // Your Secret

$amount   = number_format($booking['price'], 2, '.', '');
$currency = "LKR";
$order_id = $booking_id;

// Generate Hash
$hash = strtoupper(md5(
    $merchant_id . 
    $order_id . 
    $amount . 
    $currency . 
    strtoupper(md5($merchant_secret))
));
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Payment - MHPTS</title>
  <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <div class="card shadow">
        <div class="card-header bg-primary text-white">
          <h4 class="mb-0">Complete Your Payment</h4>
        </div>
        <div class="card-body">

          <h5>Booking Details</h5>
          <table class="table table-bordered">
            <tr><th>Booking ID</th><td><?= $booking_id ?></td></tr>
            <tr><th>Service</th><td><?= htmlspecialchars($booking['service_name']) ?></td></tr>
            <tr><th>Counselor</th><td><?= htmlspecialchars($booking['counselor_name']) ?></td></tr>
            <tr><th>Date & Time</th><td><?= $booking['booking_date'] . ' ' . $booking['start_time'] ?></td></tr>
            <tr><th>Amount</th><td><strong>Rs. <?= number_format($booking['price'], 2) ?></strong></td></tr>
          </table>

          <hr>

          <h5 class="text-center mb-4">Proceed to Secure Payment</h5>

          <form method="post" action="https://sandbox.payhere.lk/pay/checkout" id="payhere-form">

            <input type="hidden" name="merchant_id" value="<?= $merchant_id ?>">
            <input type="hidden" name="return_url" value="<?= base_url('payments/payment_return.php') ?>">
            <input type="hidden" name="cancel_url" value="<?= base_url('payments/payment_cancel.php') ?>">
            <input type="hidden" name="notify_url" value="<?= base_url('payments/payment_notify.php') ?>">

            <input type="hidden" name="order_id" value="<?= $order_id ?>">
            <input type="hidden" name="items" value="<?= htmlspecialchars($booking['service_name']) ?>">
            <input type="hidden" name="currency" value="<?= $currency ?>">
            <input type="hidden" name="amount" value="<?= $amount ?>">

            <!-- Customer Details -->
            <input type="hidden" name="first_name" value="<?= htmlspecialchars($booking['client_name']) ?>">
            <input type="hidden" name="email" value="<?= htmlspecialchars($booking['client_email']) ?>">
            <input type="hidden" name="phone" value="<?= htmlspecialchars($booking['client_phone']) ?>">
            <input type="hidden" name="address" value="<?= htmlspecialchars($booking['address']) ?>">
            <input type="hidden" name="city" value="Colombo">
            <input type="hidden" name="country" value="Sri Lanka">

            <input type="hidden" name="hash" value="<?= $hash ?>">

            <div class="text-center">
              <button type="submit" class="btn btn-success btn-lg px-5">
                Pay Rs. <?= number_format($booking['price'], 2) ?> Now
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<script>
    // Auto submit the form
    document.getElementById("payhere-form").submit();
</script>

</body>
</html>
