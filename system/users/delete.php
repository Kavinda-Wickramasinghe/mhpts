<?php
include '../../init.php';
requireLogin();

if (!hasPermission('users/delete.php')) {
    die("Access Denied");
}

$conn = dbConnect();

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Invalid User ID");
}

// Prevent a user from deleting their own account while logged in
if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $id) {
    header("Location: index.php?error=" . urlencode("You cannot delete your own account while logged in"));
    exit;
}

try {
    $conn->beginTransaction();

    // Make sure the user exists
    $check = $conn->prepare("SELECT id, role_id FROM users WHERE id = ?");
    $check->execute([$id]);
    $user = $check->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        throw new Exception("User not found");
    }

    // Don't allow deleting the last remaining Admin
    if ($user['role_id'] == 1) {
        $adminCount = $conn->query("SELECT COUNT(*) FROM users WHERE role_id = 1")->fetchColumn();
        if ($adminCount <= 1) {
            throw new Exception("Cannot delete: this is the last Admin account");
        }
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);

    $conn->commit();

    header("Location: index.php?deleted=1");
    exit;
} catch (Exception $e) {
    $conn->rollBack();

    header("Location: index.php?error=" . urlencode($e->getMessage()));
    exit;
}
