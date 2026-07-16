<?php
require_once __DIR__ . '/init.php';
$page_title = 'Permissions';
include __DIR__ . '/layout-header.php';

$conn = dbConnect();

try {
    $stmt = $conn->prepare("
        SELECT rp.*, r.role_name, m.module_name
        FROM role_permissions rp
        JOIN roles r ON rp.role_id = r.id
        JOIN modules m ON rp.module_id = m.id
        ORDER BY r.role_name, m.module_name
    ");
    $stmt->execute();
    $permissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $permissions = [];
}
?>

<div class="page-header">
    <h1><i class="fas fa-key"></i> Permissions Management</h1>
    <p>Manage role and module permissions</p>
</div>

<?php if (empty($permissions)): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> No permissions configured yet.
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body" style="padding: 0;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Module</th>
                        <th>Can View</th>
                        <th>Can Edit</th>
                        <th>Can Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($permissions as $perm): ?>
                        <tr>
                            <td><?= htmlspecialchars($perm['role_name']) ?></td>
                            <td><?= htmlspecialchars($perm['module_name']) ?></td>
                            <td><i class="fas fa-check" style="color: #28a745;"></i></td>
                            <td><i class="fas fa-check" style="color: #28a745;"></i></td>
                            <td><i class="fas fa-check" style="color: #28a745;"></i></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/layout-footer.php'; ?>
