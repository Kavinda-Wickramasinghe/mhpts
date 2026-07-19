<?php
ob_start();
include __DIR__ . '/../../init.php';
?>

<!-- Bootstrap 4 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>

<body class="bg-light">

<div class="container py-5">
    <div class="row">

        <!-- Payments -->
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="<?= WEB_URL ?>assets/img/payments.jpg"
                     class="card-img-top"
                     alt="Payments">

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Payments</h5>

                    <p class="card-text">
                        View your payment history, check payment status,
                        and manage your transactions.
                    </p>

                    <a href="<?= WEB_URL ?>client/payments.php"
                       class="btn btn-primary mt-auto">
                        View Payments
                    </a>
                </div>
            </div>
        </div>

        <!-- Booking -->
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="<?= WEB_URL ?>assets/img/booking.jpg"
                     class="card-img-top"
                     alt="Booking">

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Booking</h5>

                    <p class="card-text">
                        Create new bookings, manage existing appointments,
                        and view booking details.
                    </p>

                    <a href="<?= WEB_URL ?>book-session.php"
                       class="btn btn-primary mt-auto">
                        View Bookings
                    </a>
                </div>
            </div>
        </div>

        <!-- Tasks -->
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="<?= WEB_URL ?>assets/img/tasks.jpg"
                     class="card-img-top"
                     alt="Tasks">

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Tasks</h5>

                    <p class="card-text">
                        View assigned tasks, monitor progress,
                        and complete pending activities.
                    </p>

                    <a href="<?= WEB_URL ?>client/task.php"
                       class="btn btn-primary mt-auto">
                        View Tasks
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>

<?php
$content = ob_get_clean();
include '../layout-dashboard.php';
?>
