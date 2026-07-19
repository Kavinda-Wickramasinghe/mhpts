<?php
/**
 * dashboard.php - Counselor Dashboard
 */

ob_start();
include __DIR__ . '/../../init.php';
requireLogin();

// Only Counselors can access this page
if ($_SESSION['role_id'] != 2) {
    header("Location: ../../dashboard.php");
    exit;
}
?>

<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Welcome, <?= e($_SESSION['first_name'] ?? 'Counselor') ?>!</h2>
    <div>
      <span class="badge bg-success">Online</span>
    </div>
  </div>

  <div class="row g-4">

    <!-- Quick Stats Cards -->
    <div class="col-lg-3 col-md-6">
      <div class="card text-white bg-primary shadow-sm">
        <div class="card-body">
          <h5 class="card-title">My Clients</h5>
          <h2 class="mb-0">12</h2>
          <p class="mb-0">Active Clients</p>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6">
      <div class="card text-white bg-success shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Today's Sessions</h5>
          <h2 class="mb-0">3</h2>
          <p class="mb-0">Appointments</p>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6">
      <div class="card text-white bg-info shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Pending Tasks</h5>
          <h2 class="mb-0">7</h2>
          <p class="mb-0">To Review</p>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6">
      <div class="card text-white bg-warning shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Progress Reports</h5>
          <h2 class="mb-0">5</h2>
          <p class="mb-0">This Month</p>
        </div>
      </div>
    </div>

  </div>

  <div class="row mt-5">
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header">
          <h5>Upcoming Appointments</h5>
        </div>
        <div class="card-body">
          <p class="text-muted">No upcoming appointments scheduled.</p>
          <!-- You can populate real data here later -->
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card">
        <div class="card-header">
          <h5>Quick Actions</h5>
        </div>
        <div class="card-body">
          <a href="<?= WEB_URL ?>counselor/dashboard.php" class="btn btn-primary w-100 mb-2">Refresh Overview</a>
          <a href="<?= WEB_URL ?>book-session.php" class="btn btn-outline-primary w-100 mb-2">View Bookings</a>
          <a href="<?= WEB_URL ?>tasks.php" class="btn btn-outline-success w-100">View Tasks</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout-dashboard.php';
?>
