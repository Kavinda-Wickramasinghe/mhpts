<?php
include __DIR__ . '/../init.php';

$content = <<<HTML
<div class="container mt-5">
  <h2>Tasks</h2>
  <p>No pending tasks. This page will show actionable items related to your care.</p>
</div>
HTML;

include __DIR__ . '/layout.php';
