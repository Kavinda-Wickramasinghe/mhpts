<?php
// Development utility: create or reset admin user password
require_once __DIR__ . '/../init.php';

// Only allow running this script in development environment
if (defined('ENV') && ENV !== 'development') {
    http_response_code(403);
    echo "Forbidden\n";
    exit;
}

$conn = dbConnect();
$email = 'admin@mhpts.com';
$password = 'AdminPass123'; // Dev password — change in production
$hash = password_hash($password, PASSWORD_DEFAULT);

// Check if admin user exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
$stmt->execute([':email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    // Update password and role to Admin
    $update = $conn->prepare("UPDATE users SET password = :pw, role_id = 1 WHERE id = :id");
    $update->execute([':pw' => $hash, ':id' => $user['id']]);
    echo "Updated existing admin user (email={$email}). New password: {$password}\n";
} else {
    // Create new admin user
    $insert = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, role_id) VALUES (:fn, :ln, :email, :pw, 1)");
    $insert->execute([
        ':fn' => 'Admin',
        ':ln' => 'User',
        ':email' => $email,
        ':pw' => $hash
    ]);
    echo "Created admin user (email={$email}). Password: {$password}\n";
}

// Provide instruction where to login
echo "Login at: ";
echo sys_url('login.php');
echo "\n";

?>
