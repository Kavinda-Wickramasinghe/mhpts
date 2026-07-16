<?php
ob_start();
include '../../init.php';

$conn = dbConnect();

/* Get Counselors */
$sql = "SELECT id, first_name, last_name FROM counselors";
$stmt = $conn->query($sql);
$counselors = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Save Schedule */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    extract($_POST);

    $sql = "INSERT INTO schedules
            (counselor_id, schedule_date, start_time, end_time)
            VALUES
            (:counselor_id, :schedule_date, :start_time, :end_time)";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(':counselor_id', $counselor_id);
    $stmt->bindParam(':schedule_date', $schedule_date);
    $stmt->bindParam(':start_time', $start_time);
    $stmt->bindParam(':end_time', $end_time);

    $stmt->execute();

    echo "Schedule saved successfully!";
}
?>

<form method="post">

    <label>Counselor</label>
    <select name="counselor_id" required>
        <option value="">Select Counselor</option>

        <?php foreach ($counselors as $c) { ?>
            <option value="<?= $c['id'] ?>">
                <?= $c['first_name'] . ' ' . $c['last_name'] ?>
            </option>
        <?php } ?>

    </select>

    <br><br>

    <label>Date</label>
    <input type="date" name="schedule_date" required>

    <br><br>

    <label>Start Time</label>
    <input type="time" name="start_time" required>

    <br><br>

    <label>End Time</label>
    <input type="time" name="end_time" required>

    <br><br>

    <button type="submit">Save Schedule</button>

</form>