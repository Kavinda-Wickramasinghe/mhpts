<?php
require_once __DIR__ . '/../init.php';

$email = $argv[1] ?? 'admin@mhpts.com';
$password = $argv[2] ?? 'AdminPass123';

$conn = dbConnect();
$stmt = $conn->prepare(
    "SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.email = :email"
);
$stmt->execute([':email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    echo json_encode(['status' => 'ok', 'user_id' => $user['id'], 'role' => $user['role_name']]) . "\n";
    exit(0);
}

echo json_encode(['status' => 'fail']) . "\n";
exit(1);
