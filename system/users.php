<?php
require_once __DIR__ . '/init.php';
requireAdminPermission('users.php');
$page_title = 'Users';
include __DIR__ . '/layout-header.php';

$conn = dbConnect();
$message = '';
$error = '';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'], $_POST['id'])) {
    verify_csrf();
    $id = (int)$_POST['id'];
    if ($id !== $_SESSION['admin_user_id']) {
        try {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'User deleted successfully';
        } catch (PDOException $e) {
            $error = 'Error deleting user';
        }
    } else {
        $error = 'You cannot delete your own account';
    }
}

// Get all users
$stmt = $conn->prepare("
    SELECT u.*, r.role_name 
    FROM users u
    JOIN roles r ON u.role_id = r.id
    ORDER BY u.id DESC
");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1><i class="fas fa-users"></i> Users Management</h1>
            <p>Manage all system users</p>
        </div>
        <a href="<?= SYS_URL ?>users-create.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New User
        </a>
    </div>
</div>

<?php if ($message): ?>
    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id']) ?></td>
                        <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td>
                            <span class="badge" style="background-color: var(--primary-color); color: white;">
                                <?= htmlspecialchars($user['role_name']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= SYS_URL ?>users-edit.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-primary" style="background-color: var(--primary-color); border: none; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px;">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <?php if ($user['id'] !== $_SESSION['admin_user_id']): ?>
                                <form method="post" class="d-inline" onsubmit="return confirmDelete('<?= e($user['first_name']) ?>')"><?= csrf_field() ?><input type="hidden" name="delete" value="1"><input type="hidden" name="id" value="<?= $user['id'] ?>"><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button></form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/layout-footer.php'; ?>
