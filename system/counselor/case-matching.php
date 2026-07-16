<?php
ob_start();
include '../../init.php';

$conn = dbConnect();

/* Load Clients */
$sql = "SELECT id, firstname, lastname FROM clients";
$stmt = $conn->query($sql);
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Load Counselors */
$sql = "SELECT id, first_name, last_name FROM counselors";
$stmt = $conn->query($sql);
$counselors = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Save Match */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    extract($_POST);

    $matched_date = date('Y-m-d');

    $sql = "INSERT INTO case_matches
            (client_id, counselor_id, matched_date)
            VALUES
            (:client_id, :counselor_id, :matched_date)";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(':client_id', $client_id);
    $stmt->bindParam(':counselor_id', $counselor_id);
    $stmt->bindParam(':matched_date', $matched_date);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>
                Case matched successfully!
              </div>";
    }
}
?>

<form method="post">

    <div class="mb-3">
        <label>Client</label>
        <select name="client_id" class="form-control" required>
            <option value="">Select Client</option>

            <?php foreach ($clients as $c): ?>
                <option value="<?= $c['id'] ?>">
                    <?= $c['firstname'] . ' ' . $c['lastname'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Counselor</label>
        <select name="counselor_id" class="form-control" required>
            <option value="">Select Counselor</option>

            <?php foreach ($counselors as $c): ?>
                <option value="<?= $c['id'] ?>">
                    <?= $c['first_name'] . ' ' . $c['last_name'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">
        Match Case
    </button>

</form>v