<?php
ob_start();
include '../../init.php';
requireLogin();
$conn = dbConnect();
$sql = "SELECT u.*, r.role_name
FROM users u
JOIN roles r ON u.role_id = r.id";


$stmt = $conn->prepare($sql);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<h3>Users</h3>

<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">User deleted successfully</div>
<?php elseif (isset($_GET['updated'])): ?>
    <div class="alert alert-success">User updated successfully</div>
<?php elseif (isset($_GET['error'])): ?>
    <div class="alert alert-danger"><?= e($_GET['error']) ?></div>
<?php endif; ?>

<?php if (hasPermission('users/create.php')): ?>
    <a href="create.php" class="btn btn-primary mb-2">Add User</a>
<?php endif; ?>


<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Actions</th>
    </tr>


    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= e($u['id']) ?></td>
            <td><?= e($u['first_name'] . ' ' . $u['last_name']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><?= e($u['role_name']) ?></td>
            <td>
                <?php if (hasPermission('users/edit.php')): ?>
                    <a href="edit.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                <?php endif; ?>

                <?php if (hasPermission('users/delete.php') && $u['id'] != ($_SESSION['user_id'] ?? null)): ?>
                    <a href="delete.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger"
                        onclick="return confirm('Delete this user?')">Delete</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>


<?php
$content = ob_get_clean();
include '../layout.php';
?>


