<?php
// Simple SQL importer using the same credentials as the application.
require_once __DIR__ . '/config.php';
$host = DB_HOST === 'localhost' ? '127.0.0.1' : DB_HOST;
$user = DB_USER;
$pass = DB_PASS;
$db   = DB_NAME;
$sqlFile = __DIR__ . DIRECTORY_SEPARATOR . 'mhpts_fixed.sql';

if (!file_exists($sqlFile)) {
    fwrite(STDERR, "SQL file not found: $sqlFile\n");
    exit(1);
}

$mysqli = new mysqli($host, $user, $pass);
if ($mysqli->connect_errno) {
    fwrite(STDERR, "Connect failed: ({$mysqli->connect_errno}) {$mysqli->connect_error}\n");
    exit(1);
}

// Create database if missing
if (!$mysqli->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    fwrite(STDERR, "Failed to create database: " . $mysqli->error . "\n");
    exit(1);
}

if (!$mysqli->select_db($db)) {
    fwrite(STDERR, "Failed to select database $db: " . $mysqli->error . "\n");
    exit(1);
}

$sql = file_get_contents($sqlFile);
if ($sql === false) {
    fwrite(STDERR, "Failed to read SQL file\n");
    exit(1);
}

// Disable foreign key checks during import
$sql = "SET FOREIGN_KEY_CHECKS=0;\n" . $sql . "\nSET FOREIGN_KEY_CHECKS=1;";

// Execute as multi query
if ($mysqli->multi_query($sql)) {
    do {
        if ($result = $mysqli->store_result()) {
            $result->free();
        }
    } while ($mysqli->more_results() && $mysqli->next_result());
    echo "Database import completed.\n";
    exit(0);
} else {
    fwrite(STDERR, "Import failed: " . $mysqli->error . "\n");
    exit(1);
}

?>
