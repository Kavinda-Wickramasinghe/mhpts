<?php
// Logout action - destroys session and redirects to home
include __DIR__ . '/../init.php';

// clear session and redirect
session_unset();
session_destroy();
header('Location: /index.php');
exit;
