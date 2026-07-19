<?php


include __DIR__ . '/../../init.php';


$pdo = dbconnect();
$user_id = $_SESSION['user_id'] ?? null;
$sql = "SELECT * FROM clients WHERE user_id=:user_id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$clients = $stmt->fetch(PDO::FETCH_ASSOC);


$client_id = $clients['id'];


if (isset($_POST['book_now'])) {


    extract($_POST);


    $sql = "
    INSERT INTO bookings(
        client_id,
        service_id,
        booking_date,
        start_time,
        end_time,
        status
    )
    VALUES(
        :client_id,
        :service_id,
        :date,
        :start,
        :end,
        'Pending'
    )
    ";


    $stmt = $pdo->prepare($sql);


    $stmt->bindParam(':client_id', $client_id);
    $stmt->bindParam(':service_id', $service_id);
    $stmt->bindParam(':date', $booking_date);
    $stmt->bindParam(':start', $start_time);
    $stmt->bindParam(':end', $end_time);


    $stmt->execute();


    echo "Booking Created (Waiting for Counselor Assignment)";
}
