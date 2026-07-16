<?php
require_once __DIR__ . '/init.php';
$page_title = 'Counselors';
include __DIR__ . '/layout-header.php';

$conn = dbConnect();

// Get all counselors (users with role_id = 2)
$stmt = $conn->prepare("
    SELECT u.* 
    FROM users u
    WHERE u.role_id = 2
    ORDER BY u.id DESC
");
$stmt->execute();
$counselors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1><i class="fas fa-user-tie"></i> Counselors Management</h1>
            <p>Manage all counselors in the system</p>
        </div>
        <a href="<?= SYS_URL ?>users-create.php?role=2" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Counselor
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($counselors as $counselor): ?>
                    <tr>
                        <td><?= htmlspecialchars($counselor['id']) ?></td>
                        <td><?= htmlspecialchars($counselor['first_name'] . ' ' . $counselor['last_name']) ?></td>
                        <td><?= htmlspecialchars($counselor['email']) ?></td>
                        <td><?= htmlspecialchars($counselor['phone'] ?? '-') ?></td>
                        <td>
                            <a href="<?= SYS_URL ?>users-edit.php?id=<?= $counselor['id'] ?>" class="btn btn-sm btn-primary" style="background-color: var(--primary-color); border: none; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px;">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/layout-footer.php'; ?>
