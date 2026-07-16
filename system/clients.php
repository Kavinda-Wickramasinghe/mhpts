<?php
require_once __DIR__ . '/init.php';
$page_title = 'Clients';
include __DIR__ . '/layout-header.php';

$conn = dbConnect();

// Get all clients (users with role_id = 3)
$stmt = $conn->prepare("
    SELECT u.* 
    FROM users u
    WHERE u.role_id = 3
    ORDER BY u.id DESC
");
$stmt->execute();
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1><i class="fas fa-user"></i> Clients Management</h1>
            <p>Manage all clients in the system</p>
        </div>
        <a href="<?= SYS_URL ?>users-create.php?role=3" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Client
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
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><?= htmlspecialchars($client['id']) ?></td>
                        <td><?= htmlspecialchars($client['first_name'] . ' ' . $client['last_name']) ?></td>
                        <td><?= htmlspecialchars($client['email']) ?></td>
                        <td><?= htmlspecialchars($client['phone'] ?? '-') ?></td>
                        <td>
                            <a href="<?= SYS_URL ?>users-edit.php?id=<?= $client['id'] ?>" class="btn btn-sm btn-primary" style="background-color: var(--primary-color); border: none; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px;">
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
