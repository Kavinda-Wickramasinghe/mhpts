<?php


ob_start();


include __DIR__ . '/../../init.php';


$pdo = dbConnect();


/*
|--------------------------------------------------------------------------
| Get Active Services
|--------------------------------------------------------------------------
*/


$sql = "SELECT * FROM services WHERE status='Active'";


$stmt = $pdo->prepare($sql);


$stmt->execute();


$services = $stmt->fetchAll(PDO::FETCH_ASSOC);


$available_slots = [];


/*
|--------------------------------------------------------------------------
| Search Slots
|--------------------------------------------------------------------------
*/


if (isset($_POST['search'])) {


    extract($_POST);


    /*
    |--------------------------------------------------------------------------
    | Validations
    |--------------------------------------------------------------------------
    */


    if (empty($service_id)) {


        $error = "Please Select Service";
    } elseif (empty($booking_date)) {


        $error = "Booking Date Required";
    } else {


        /*
        |--------------------------------------------------------------------------
        | Get Selected Service
        |--------------------------------------------------------------------------
        */


        $slots = [];


        $sql = "SELECT * FROM services WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $service_id);
        $stmt->execute();
        $service = $stmt->fetch(PDO::FETCH_ASSOC);


        $duration = $service['duration'];


        $opening = "09:00:00";
        $closing = "18:00:00";


        $current = strtotime($opening);
        $end_day = strtotime($closing);


        while ($current < $end_day) {


            $start = date("H:i:s", $current);


            $end = date(
                "H:i:s",
                strtotime("+$duration minutes", $current)
            );


            if (strtotime($end) <= $end_day) {


                /*
        |--------------------------------------------------------------------------
        | CHECK ALL COUNSELORS
        |--------------------------------------------------------------------------
        */


                $sql = "
        SELECT COUNT(*) as total
        FROM bookings
        WHERE booking_date=:date
        AND counselor_id IS NOT NULL
        AND (
            start_time < :end_time
            AND end_time > :start_time
        )
        ";


                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':date', $booking_date);
                $stmt->bindParam(':start_time', $start);
                $stmt->bindParam(':end_time', $end);
                $stmt->execute();


                $count = $stmt->fetch(PDO::FETCH_ASSOC);


                /*
        |--------------------------------------------------------------------------
        | If ALL counselors NOT full
        |--------------------------------------------------------------------------
        */


                if ($count['total'] < 4) {


                    $slots[] = [
                        'start' => $start,
                        'end' => $end
                    ];
                }
            }


            $current = strtotime("+15 minutes", $current);
        }
    }
}
?>
<h2> Booking</h2>


<form method="POST">


    <select name="service_id">


        <option value="">Select Service</option>


        <?php foreach ($services as $service) { ?>


            <option value="<?= $service['id'] ?>">


                <?= $service['service_name'] ?>


                (<?= $service['duration'] ?> Minutes)


            </option>


        <?php } ?>


    </select>


    <br><br>


    <input type="date" name="booking_date">


    <br><br>


    <button type="submit" name="search">


        Search Available Slots


    </button>


</form>
<div class="slot-container">
    <?php if (!empty($slots)) { ?>
        <?php foreach ($slots as $slot) { ?>


            <form method="POST" action="confirm-booking.php">


                <input type="hidden" name="start_time" value="<?= $slot['start'] ?>">
                <input type="hidden" name="end_time" value="<?= $slot['end'] ?>">
                <input type="hidden" name="service_id" value="<?= $service_id ?>">
                <input type="hidden" name="booking_date" value="<?= $booking_date ?>">


                <button type="submit" class="slot-card" name="book_now">


                    <?= date("h:i A", strtotime($slot['start'])) ?>
                    -
                    <?= date("h:i A", strtotime($slot['end'])) ?>


                </button>


            </form>


        <?php } ?>
    <?php } ?>
</div>


