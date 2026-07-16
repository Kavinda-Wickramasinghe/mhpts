<?php
require_once __DIR__ . '/init.php';
$page_title = 'Modules';
include __DIR__ . '/layout-header.php';

$conn = dbConnect();

try {
    $stmt = $conn->prepare("SELECT * FROM modules ORDER BY module_index");
    $stmt->execute();
    $modules = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $modules = [];
}
?>

<div class="page-header">
    <h1><i class="fas fa-cube"></i> Modules Management</h1>
    <p>Manage system modules and features</p>
</div>

<?php if (empty($modules)): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> No modules found in the system.
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body" style="padding: 0;">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Module Name</th>
                        <th>URL</th>
                        <th>Index</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($modules as $module): ?>
                        <tr>
                            <td><?= htmlspecialchars($module['id']) ?></td>
                            <td><?= htmlspecialchars($module['module_name']) ?></td>
                            <td><?= htmlspecialchars($module['module_url'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($module['module_index'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/layout-footer.php'; ?>
