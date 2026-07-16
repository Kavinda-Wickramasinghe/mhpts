<?php
/**
 * booking.php - Create Booking & Redirect to Payment
 * MHPTS - Mental Health Support System
 */

include '../init.php';
requireLogin();

// Only Clients can book
if ($_SESSION['role_id'] != 4) { 
    $_SESSION['flash'] = ['message' => 'Access denied. Only clients can book sessions.', 'type' => 'danger'];
    header("Location: ../dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: book-session.php");
    exit;
}

// Get and sanitize form data
$counselor_id = (int)$_POST['counselor_id'];
$service_id   = (int)$_POST['service_id'];
$schedule_id  = (int)$_POST['schedule_id'];
$booking_date = data_clean($_POST['booking_date']);
$start_time   = data_clean($_POST['start_time']);
$end_time     = data_clean($_POST['end_time']);
$concern      = data_clean($_POST['concern'] ?? '');

$client_id = $_SESSION['user_id'];

if (empty($counselor_id) || empty($service_id) || empty($booking_date)) {
    $_SESSION['flash'] = ['message' => 'Missing required booking information.', 'type' => 'danger'];
    header("Location: book-session.php");
    exit;
}

$conn = dbconnect();

try {
    // Check if schedule slot is still available
    $stmt = $conn->prepare("SELECT status FROM counselor_schedules WHERE id = ? AND status = 'Available'");
    $stmt->execute([$schedule_id]);
    if (!$stmt->fetch()) {
        $_SESSION['flash'] = ['message' => 'Selected time slot is no longer available.', 'type' => 'danger'];
        header("Location: book-session.php");
        exit;
    }

    // Create Booking
    $stmt = $conn->prepare("
        INSERT INTO bookings 
        (client_id, counselor_id, service_id, schedule_id, booking_date, start_time, end_time, concern, status, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())
    ");

    $stmt->execute([
        $client_id,
        $counselor_id,
        $service_id,
        $schedule_id,
        $booking_date,
        $start_time,
        $end_time,
        $concern
    ]);

    $booking_id = $conn->lastInsertId();

    // Mark schedule as Booked
    $stmt = $conn->prepare("UPDATE counselor_schedules SET status = 'Booked' WHERE id = ?");
    $stmt->execute([$schedule_id]);

    // Success - Redirect to Payment
    $_SESSION['flash'] = ['message' => 'Booking created successfully. Please complete payment.', 'type' => 'success'];
    header("Location: payments.php?booking_id=" . $booking_id);
    exit;

} catch (Exception $e) {
    $_SESSION['flash'] = ['message' => 'Failed to create booking. Please try again.', 'type' => 'danger'];
    header("Location: book-session.php");
    exit;
}
?>