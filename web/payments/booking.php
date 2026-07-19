<?php
/**
 * booking.php - Create Booking & Redirect to Payment
 * MHPTS - Mental Health Support System
 */

include __DIR__ . '/../../init.php';
requireLogin();

// Only Clients can book
if ($_SESSION['role_id'] != 4) { 
    $_SESSION['flash'] = ['message' => 'Access denied. Only clients can book sessions.', 'type' => 'danger'];
    header('Location: ' . WEB_URL . 'dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . WEB_URL . 'book-session.php');
    exit;
}

// Get and sanitize form data
$counselor_id = (int)$_POST['counselor_id'];
$service_id   = (int)$_POST['service_id'];
$schedule_id  = (int)$_POST['schedule_id'];
$booking_date = data_clean($_POST['booking_date']);
$concern      = data_clean($_POST['concern'] ?? '');

if (empty($counselor_id) || empty($service_id) || empty($booking_date)) {
    $_SESSION['flash'] = ['message' => 'Missing required booking information.', 'type' => 'danger'];
    header('Location: ' . WEB_URL . 'book-session.php');
    exit;
}

$conn = dbconnect();

try {
    $conn->beginTransaction();
    $stmt = $conn->prepare('SELECT id FROM clients WHERE user_id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $client_id = (int)$stmt->fetchColumn();
    if (!$client_id) {
        throw new RuntimeException('Your client profile is incomplete.');
    }

    $stmt = $conn->prepare("SELECT id FROM services WHERE id=? AND status='Active'");
    $stmt->execute([$service_id]);
    if (!$stmt->fetchColumn()) throw new RuntimeException('The selected service is unavailable.');

    // Check if schedule slot is still available and load its stored timing
    $stmt = $conn->prepare("SELECT counselor_id, schedule_date, start_time, end_time, status FROM counselor_schedules WHERE id = ? AND status = 'Available' FOR UPDATE");
    $stmt->execute([$schedule_id]);

    $schedule = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$schedule) {
        $_SESSION['flash'] = ['message' => 'Selected time slot is no longer available.', 'type' => 'danger'];
        header('Location: ' . WEB_URL . 'book-session.php');
        exit;
    }

    if ((int)$schedule['counselor_id'] !== $counselor_id || $schedule['schedule_date'] !== $booking_date) {
        $_SESSION['flash'] = ['message' => 'Selected booking details do not match the schedule.', 'type' => 'danger'];
        header('Location: ' . WEB_URL . 'book-session.php');
        exit;
    }

    $start_time = $schedule['start_time'];
    $end_time = $schedule['end_time'];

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

    $conn->commit();

    // Success - Redirect to Payment
    $_SESSION['flash'] = ['message' => 'Booking created successfully. Please complete payment.', 'type' => 'success'];
    header('Location: ' . WEB_URL . 'payments/payments.php?booking_id=' . $booking_id);
    exit;

} catch (Exception $e) {
    if ($conn->inTransaction()) $conn->rollBack();
    $_SESSION['flash'] = ['message' => 'Failed to create booking. Please try again.', 'type' => 'danger'];
    header('Location: ' . WEB_URL . 'book-session.php');
    exit;
}
?>
