<?php
ob_start();
include __DIR__ . '/../../init.php';
?>
<section class="py-5">
  <div class="container">
    <h2>Client Area</h2>
    <p>Welcome to the client area. This is a simple placeholder index page.</p>
    <p><a href="register.php" class="btn btn-primary">Register</a> <a href="login.php" class="btn btn-secondary">Login</a></p>
  </div>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>