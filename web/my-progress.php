<?php
include __DIR__ . '/../init.php';

$content = <<<HTML
<div class="container mt-5">
  <h2>My Progress</h2>
  <p>Your progress summary will appear here once you have active sessions.</p>
</div>
HTML;

include __DIR__ . '/layout.php';
