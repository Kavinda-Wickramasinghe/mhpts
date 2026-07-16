<?php
ob_start();
include __DIR__ . '/../init.php';
?>
<section class="py-5">
  <div class="container">
    <h2>Counselors (Public)</h2>
    <p>Public list of counselors. Placeholder page.</p>
  </div>
</section>
<?php
$content = ob_get_clean();
include 'layout.php';
?>