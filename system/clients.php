<?php
require_once __DIR__ . '/init.php';
requireAdminPermission('clients.php');
$page_title = 'Clients';
include __DIR__ . '/layout-header.php';

$conn = dbConnect();

// Get all clients (role_id = 4 in the canonical schema)
$stmt = $conn->prepare("
    SELECT u.*, c.id AS client_id, c.title, c.address, c.district, c.nic,
           c.telephone, c.mobile, c.gender, c.dob
    FROM users u
    LEFT JOIN clients c ON c.user_id = u.id
    WHERE u.role_id = 4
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
        <a href="<?= SYS_URL ?>client-create.php" class="btn btn-primary">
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
                        <td><?= htmlspecialchars($client['mobile'] ?? $client['phone'] ?? '-') ?></td>
                        <td>
                            <a href="<?= SYS_URL ?>client-profile.php?id=<?= $client['id'] ?>" class="btn btn-sm btn-info"><i class="fas fa-eye"></i> View</a>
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
