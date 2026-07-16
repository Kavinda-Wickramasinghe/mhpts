<?php
session_start();
session_destroy();
require_once __DIR__ . '/../config.php';
header('Location: ' . SYS_URL . 'login.php');
exit;
