<?php
require_once __DIR__ . '/init.php';
$page_title = 'Roles';
include __DIR__ . '/layout-header.php';

$conn = dbConnect();
$stmt = $conn->prepare("SELECT * FROM roles ORDER BY id");
$stmt->execute();
$roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <h1><i class="fas fa-lock"></i> Roles Management</h1>
    <p>Manage user roles and permissions</p>
</div>

<div class="card">
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Role Name</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roles as $role): ?>
                    <tr>
                        <td><?= htmlspecialchars($role['id']) ?></td>
                        <td><?= htmlspecialchars($role['role_name']) ?></td>
                        <td><?= htmlspecialchars($role['description'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/layout-footer.php'; ?>
