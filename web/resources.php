<?php
ob_start();
include __DIR__ . '/../init.php';
?>
<section class="py-5">
  <div class="container">
    <h2>Resources</h2>
    <p>This section is coming soon. Placeholder page created to avoid 404s.</p>
  </div>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>
