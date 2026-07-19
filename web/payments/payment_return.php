<?php
/**
 * payment_return.php - User is redirected here after successful payment
 */

include __DIR__ . '/../../init.php';
requireLogin();

$booking_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($booking_id > 0) {
    $conn = dbconnect();
    
    // Update booking status to Confirmed
    $stmt = $conn->prepare("UPDATE bookings SET status = 'Confirmed' WHERE id = ?");
    $stmt->execute([$booking_id]);

    $_SESSION['flash'] = [
        'message' => 'Payment Successful! Your booking has been confirmed.',
        'type' => 'success'
    ];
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
          <h1 class="text-success display-1">✓</h1>
          <h2>Payment Successful!</h2>
          <p class="lead">Thank you for your payment. Your booking has been confirmed.</p>
          
          <a href="../dashboard.php" class="btn btn-primary btn-lg mt-4">
            Go to Dashboard
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
