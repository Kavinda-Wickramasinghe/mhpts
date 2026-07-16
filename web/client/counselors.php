<?php
ob_start();
include __DIR__ . '/../../init.php';
?>
<section class="py-5">
  <div class="container">
    <h2>Counselors</h2>
    <p>List of counselors will appear here. Placeholder to avoid 404s.</p>
  </div>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>