<?php
include __DIR__ . '/../init.php';
try {
    $conn = dbconnect();
    $stmt = $conn->prepare('SELECT id,email,first_name,password,role_id FROM users WHERE email = ?');
    $stmt->execute(['testclient+auto@example.com']);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    header('Content-Type: application/json');
    echo json_encode($row);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>