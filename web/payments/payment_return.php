<?php
/**
 * payment_return.php - User is redirected here after successful payment
 */

include __DIR__ . '/../../init.php';
requireLogin();

$booking_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

$booking = null;
if ($booking_id > 0) {
    $conn = dbconnect();
    $stmt = $conn->prepare('SELECT b.id,b.status FROM bookings b JOIN clients c ON c.id=b.client_id WHERE b.id=? AND c.user_id=?');
    $stmt->execute([$booking_id, $_SESSION['user_id']]);
    $booking = $stmt->fetch();
}
if (!$booking) {
    http_response_code(404);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Payment Successful - MHPTS</title>
  <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-6 text-center">
      <div class="card shadow">
        <div class="card-body p-5">
          <h1 class="text-primary display-1">✓</h1>
          <h2>Payment response received</h2>
          <?php if (!$booking): ?>
            <p class="lead text-danger">The referenced booking could not be found.</p>
          <?php elseif ($booking['status'] === 'Confirmed'): ?>
            <p class="lead text-success">Your verified payment is complete and the booking is confirmed.</p>
          <?php else: ?>
            <p class="lead">Your payment is being verified. The booking will be confirmed after PayHere sends its signed notification.</p>
          <?php endif; ?>
          
          <a href="<?= WEB_URL ?>dashboard.php" class="btn btn-primary btn-lg mt-4">
            Go to Dashboard
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
