<?php
require_once __DIR__ . '/init.php';

if (!isAdmin()) {
    http_response_code(403);
    exit('Administrator access required.');
}

$conn = dbConnect();
$messages = [];

function columnExists(PDO $conn, string $table, string $column): bool {
    $stmt = $conn->prepare("SHOW COLUMNS FROM `$table` LIKE ?");
    $stmt->execute([$column]);
    return (bool)$stmt->fetch();
}

try {
    if (!columnExists($conn, 'roles', 'description')) {
        $conn->exec("ALTER TABLE roles ADD description VARCHAR(255) DEFAULT NULL");
        $messages[] = 'Added roles.description';
    }
    if (!columnExists($conn, 'users', 'phone')) {
        $conn->exec("ALTER TABLE users ADD phone VARCHAR(20) DEFAULT NULL AFTER email");
        $messages[] = 'Added users.phone';
    }

    $conn->exec("CREATE TABLE IF NOT EXISTS modules (
        id INT NOT NULL AUTO_INCREMENT,
        module_name VARCHAR(100) NOT NULL,
        url VARCHAR(255) DEFAULT NULL,
        module_url VARCHAR(255) DEFAULT NULL,
        parent_id INT DEFAULT NULL,
        action VARCHAR(30) DEFAULT NULL,
        module_index INT DEFAULT 0,
        ismenu TINYINT(1) DEFAULT 1,
        PRIMARY KEY (id),
        CONSTRAINT fk_modules_parent FOREIGN KEY (parent_id) REFERENCES modules(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    if (!columnExists($conn, 'modules', 'module_url')) {
        $conn->exec("ALTER TABLE modules ADD module_url VARCHAR(255) DEFAULT NULL AFTER url");
    }

    $conn->exec("CREATE TABLE IF NOT EXISTS role_permissions (
        role_id INT NOT NULL,
        module_id INT NOT NULL,
        PRIMARY KEY (role_id, module_id),
        CONSTRAINT fk_permissions_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
        CONSTRAINT fk_permissions_module FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $defaults = [
        ['Dashboard', 'dashboard.php'], ['Users', 'users.php'], ['Counselors', 'counselors.php'],
        ['Clients', 'clients.php'], ['Schedules', 'schedules.php'], ['Case Assignments', 'case-assignments.php'],
        ['Roles', 'roles.php'], ['Modules', 'modules.php'], ['Permissions', 'permissions.php']
    ];
    $find = $conn->prepare('SELECT id FROM modules WHERE url = ? OR module_url = ? LIMIT 1');
    $insert = $conn->prepare('INSERT INTO modules (module_name, url, module_url, module_index, ismenu) VALUES (?, ?, ?, ?, 1)');
    foreach ($defaults as $index => [$name, $url]) {
        $find->execute([$url, $url]);
        if (!$find->fetchColumn()) $insert->execute([$name, $url, $url, $index + 1]);
    }
    $conn->exec('INSERT IGNORE INTO role_permissions (role_id, module_id) SELECT 1, id FROM modules');
    $messages[] = 'System schema is up to date';
} catch (Throwable $e) {
    $messages[] = 'Migration failed: ' . $e->getMessage();
}

$page_title = 'System Migration';
include __DIR__ . '/layout-header.php';
?>
<div class="page-header"><h1><i class="fas fa-database"></i> System Migration</h1></div>
<?php foreach ($messages as $message): ?>
  <div class="alert <?= str_contains($message, 'failed') ? 'alert-danger' : 'alert-success' ?>"><?= e($message) ?></div>
<?php endforeach; ?>
<a class="btn btn-primary" href="<?= SYS_URL ?>dashboard.php">Return to Dashboard</a>
<?php include __DIR__ . '/layout-footer.php'; ?>
