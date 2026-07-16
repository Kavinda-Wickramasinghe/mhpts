<?php
require_once __DIR__ . '/../init.php';

if (defined('ENV') && ENV !== 'development') {
    echo "This seeder is for development only.\n";
    exit;
}

$conn = dbConnect();

// Create `modules` table if missing
$conn->exec("CREATE TABLE IF NOT EXISTS modules (
  id INT NOT NULL AUTO_INCREMENT,
  module_name VARCHAR(255) NOT NULL,
  url VARCHAR(255) DEFAULT NULL,
  parent_id INT DEFAULT NULL,
  ismenu TINYINT(1) DEFAULT 1,
  module_index INT DEFAULT 0,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Create role_permissions
$conn->exec("CREATE TABLE IF NOT EXISTS role_permissions (
  id INT NOT NULL AUTO_INCREMENT,
  role_id INT NOT NULL,
  module_id INT NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Insert sample top-level module and a child
$stmt = $conn->prepare("SELECT COUNT(*) FROM modules");
$stmt->execute();
$count = $stmt->fetchColumn();

if ($count == 0) {
    $conn->beginTransaction();
    $ins = $conn->prepare("INSERT INTO modules (module_name, url, parent_id, ismenu, module_index) VALUES (?, ?, NULL, 1, 1)");
    $ins->execute(['Users', 'users/index.php']);
    $parent_id = $conn->lastInsertId();

    $ins2 = $conn->prepare("INSERT INTO modules (module_name, url, parent_id, ismenu, module_index) VALUES (?, ?, ?, 1, 1)");
    $ins2->execute(['Manage Users', 'users/index.php', $parent_id]);

    // assign to Admin role (1)
    $modStmt = $conn->prepare("SELECT id FROM modules WHERE module_name = ? LIMIT 1");
    $modStmt->execute(['Users']);
    $modId = $modStmt->fetchColumn();
    $perm = $conn->prepare("INSERT INTO role_permissions (role_id, module_id) VALUES (?, ?)");
    $perm->execute([1, $modId]);

    $conn->commit();
    echo "Seeded modules and permissions.\n";
} else {
    echo "Modules table already has data — skipping seeding.\n";
}

?>
