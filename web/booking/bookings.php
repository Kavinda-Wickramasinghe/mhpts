<?php
include __DIR__ . '/../../init.php';
$pdo = dbConnect();
$sql = "
SELECT b.*, s.service_name
FROM bookings b
JOIN services s ON s.id=b.service_id
WHERE b.status='Pending'
";


$stmt = $pdo->prepare($sql);
$stmt->execute();
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>
<?php foreach ($bookings as $b) { ?>


    <form method="POST" action="assign.php">
        <p><?= $b['booking_date'] ?></p>
        <p><?= $b['service_name'] ?></p>


        <select name="counselor_id">


            <option value="1">Anna</option>
            <option value="2">Bella</option>
            <option value="3">Clara</option>
            <option value="4">Diana</option>


        </select>


        <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">


        <button type="submit" name="assign_counselor">Assign Counselor</button>


    </form>


<?php } ?>


system/booking/assign.php
<?php


include __DIR__ . '/../../init.php';


$pdo = dbConnect();


extract($_POST);


$sql = "
UPDATE bookings
SET counselor_id=:counselor,
status='Confirmed'
WHERE id=:id
";


$stmt = $pdo->prepare($sql);
$stmt->bindParam(':counselor', $counselor_id);
$stmt->bindParam(':id', $booking_id);
$stmt->execute();


echo "Counselor Assigned";



