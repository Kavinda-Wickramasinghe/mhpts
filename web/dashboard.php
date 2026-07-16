<?php
ob_start();
include __DIR__ . '/../init.php';
//requireLogin();
?>


<!-- Page Content -->
<div class="container">
  <h2 class="mb-4">Welcome, <?= e($_SESSION['first_name'] ?? 'User') ?>!</h2>

  <div class="row">
    <!-- Quick Stats -->
    <div class="col-md-4">
      <div class="card text-white bg-primary mb-3">
        <div class="card-body">
          <h5>Next Appointment</h5>
          <h3>No upcoming sessions</h3>
          <a href="book-session.php" class="btn btn-light btn-sm">Book Now</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-white bg-success mb-3">
        <div class="card-body">
          <h5>Progress Level</h5>
          <h3>Medium</h3>
          <a href="my-progress.php" class="btn btn-light btn-sm">View Progress</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-white bg-info mb-3">
        <div class="card-body">
          <h5>Pending Tasks</h5>
          <h3>3</h3>
          <a href="tasks.php" class="btn btn-light btn-sm">View Tasks</a>
        </div>
      </div>
    </div>
  </div>

  <div class="mt-5">
    <h4>Recent Activity</h4>
    <p class="text-muted">Your recent bookings and progress updates will appear here.</p>
  </div>
</div>

<?php
$content = ob_get_clean();
include 'layout.php';
?>