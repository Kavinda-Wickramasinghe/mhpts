<?php
require_once __DIR__ . '/init.php';
requireAdminPermission('counselors.php');
$page_title = 'Counselors';
include __DIR__ . '/layout-header.php';

$conn = dbConnect();

// Get all counselors (users with role_id = 2)
$stmt = $conn->prepare("
    SELECT u.id, c.id AS counselor_id, u.first_name, u.last_name, u.email, u.status,
           c.title, c.specialization, c.experience_years, c.mobile, c.status AS counselor_status
    FROM users u
    INNER JOIN counselors c ON c.user_id = u.id
    WHERE u.role_id = 2
    ORDER BY c.id DESC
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
        <a href="<?= SYS_URL ?>counselor-create.php" class="btn btn-primary">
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
                    <th>Specialization</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($counselors as $counselor): ?>
                    <tr>
                        <td><?= htmlspecialchars($counselor['id']) ?></td>
                        <td><?= htmlspecialchars(trim(($counselor['title'] ?? '') . ' ' . $counselor['first_name'] . ' ' . $counselor['last_name'])) ?></td>
                        <td><?= htmlspecialchars($counselor['specialization'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($counselor['email']) ?></td>
                        <td><?= htmlspecialchars($counselor['mobile'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($counselor['counselor_status'] ?? $counselor['status'] ?? '-') ?></td>
                        <td>
                            <a href="<?= SYS_URL ?>counselor-profile.php?id=<?= $counselor['counselor_id'] ?>" class="btn btn-sm btn-info"><i class="fas fa-eye"></i> View</a>
                            <a href="<?= SYS_URL ?>counselor-edit.php?id=<?= $counselor['counselor_id'] ?>" class="btn btn-sm btn-primary" style="background-color: var(--primary-color); border: none; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px;">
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
