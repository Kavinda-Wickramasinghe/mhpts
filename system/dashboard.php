<?php
require_once __DIR__ . '/init.php';
requireAdminPermission('dashboard.php');
$page_title = 'Dashboard';
include __DIR__ . '/layout-header.php';

$conn = dbConnect();

// Get statistics
$users_count = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$counselors_count = $conn->query("SELECT COUNT(*) FROM users WHERE role_id = 2")->fetchColumn();
$clients_count = $conn->query("SELECT COUNT(*) FROM users WHERE role_id = 4")->fetchColumn();
$roles_count = $conn->query("SELECT COUNT(*) FROM roles")->fetchColumn();
?>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="fas fa-chart-line"></i> Dashboard</h1>
    <p>Welcome back, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></p>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body" style="text-align: center; padding: 25px;">
                <div style="font-size: 32px; color: var(--primary-color); margin-bottom: 10px;">
                    <i class="fas fa-users"></i>
                </div>
                <div style="font-size: 24px; font-weight: 700; color: var(--secondary-color);">
                    <?= $users_count ?>
                </div>
                <div style="color: #999999; font-size: 14px; margin-top: 5px;">
                    Total Users
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card">
            <div class="card-body" style="text-align: center; padding: 25px;">
                <div style="font-size: 32px; color: #28a745; margin-bottom: 10px;">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div style="font-size: 24px; font-weight: 700; color: var(--secondary-color);">
                    <?= $counselors_count ?>
                </div>
                <div style="color: #999999; font-size: 14px; margin-top: 5px;">
                    Counselors
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card">
            <div class="card-body" style="text-align: center; padding: 25px;">
                <div style="font-size: 32px; color: #ffc107; margin-bottom: 10px;">
                    <i class="fas fa-user"></i>
                </div>
                <div style="font-size: 24px; font-weight: 700; color: var(--secondary-color);">
                    <?= $clients_count ?>
                </div>
                <div style="color: #999999; font-size: 14px; margin-top: 5px;">
                    Clients
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card">
            <div class="card-body" style="text-align: center; padding: 25px;">
                <div style="font-size: 32px; color: #dc3545; margin-bottom: 10px;">
                    <i class="fas fa-lock"></i>
                </div>
                <div style="font-size: 24px; font-weight: 700; color: var(--secondary-color);">
                    <?= $roles_count ?>
                </div>
                <div style="color: #999999; font-size: 14px; margin-top: 5px;">
                    Roles
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-history"></i> Recent Users
            </div>
            <div class="card-body" style="padding: 0;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $conn->prepare("
                            SELECT u.id, u.first_name, u.last_name, u.email, r.role_name 
                            FROM users u
                            JOIN roles r ON u.role_id = r.id
                            ORDER BY u.id DESC
                            LIMIT 5
                        ");
                        $stmt->execute();
                        $recent_users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        foreach ($recent_users as $user):
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td>
                                    <span class="badge" style="background-color: var(--primary-color); color: white;">
                                        <?= htmlspecialchars($user['role_name']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle"></i> Quick Actions
            </div>
            <div class="card-body">
                <div style="display: grid; gap: 10px;">
                    <a href="<?= SYS_URL ?>users.php" class="btn btn-primary" style="text-align: left;">
                        <i class="fas fa-user-plus"></i> Manage Users
                    </a>
                    <a href="<?= SYS_URL ?>counselors.php" class="btn btn-primary" style="text-align: left;">
                        <i class="fas fa-user-tie"></i> Manage Counselors
                    </a>
                    <a href="<?= SYS_URL ?>clients.php" class="btn btn-primary" style="text-align: left;">
                        <i class="fas fa-user"></i> Manage Clients
                    </a>
                    <a href="<?= SYS_URL ?>roles.php" class="btn btn-primary" style="text-align: left;">
                        <i class="fas fa-lock"></i> Manage Roles
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout-footer.php'; ?>
