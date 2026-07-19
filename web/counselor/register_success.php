<?php
/**
 * register_success.php - Registration Success Page
 */

include __DIR__ . '/../../init.php';
?>

<?php include '../layout.php'; ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <div class="card shadow text-center">
        <div class="card-body p-5">
          
          <div class="mb-4">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
          </div>

          <h2 class="text-success mb-3">Registration Successful!</h2>
          
          <p class="lead mb-4">
            Thank you for registering as a Counselor. 
            Your account has been created successfully.
          </p>

          <p class="text-muted mb-4">
            Please <strong>log in</strong> using your email and password to access your dashboard and start managing your counseling sessions.
          </p>

          <div class="d-grid gap-2">
            <a href="login.php" class="btn btn-primary btn-lg">
              Go to Login
            </a>
          </div>

          <hr class="my-4">

          <p class="text-muted small">
            If you have any questions, feel free to contact our support team.
          </p>

        </div>
      </div>
    </div>
  </div>
</div>

<?php include '../layout.php'; ?>
