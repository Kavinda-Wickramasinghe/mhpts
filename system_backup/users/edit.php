<?php
ob_start();
include '../../init.php';
requireLogin();

if (!hasPermission('users/edit.php')) {
    die("Access Denied");
}

$conn = dbConnect();
    
// 🔹 Get user ID
$id = $_GET['id'] ?? null;

if (!$id) {
    die("Invalid User ID");
}

// 🔹 Load user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found");
}

// 🔹 Load roles
$roles = $conn->query("SELECT * FROM roles")->fetchAll(PDO::FETCH_ASSOC);

// 🔹 UPDATE LOGIC
if ($_POST) {

    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $role_id    = $_POST['role_id'] ?? '';

    try {

        if ($first_name === '' || $last_name === '' || $email === '' || $role_id === '') {
            throw new Exception("All fields (except password) are required");
        }

        // 🔹 If password entered → hash it
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $sql = "UPDATE users SET
                        first_name = :fname,
                        last_name = :lname,
                        email = :email,
                        password = :password,
                        role_id = :role_id
                    WHERE id = :id";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ':fname' => $first_name,
                ':lname' => $last_name,
                ':email' => $email,
                ':password' => $hashed,
                ':role_id' => $role_id,
                ':id' => $id
            ]);
        } else {
            // 🔹 No password change
            $sql = "UPDATE users SET
                        first_name = :fname,
                        last_name = :lname,
                        email = :email,
                        role_id = :role_id
                    WHERE id = :id";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ':fname' => $first_name,
                ':lname' => $last_name,
                ':email' => $email,
                ':role_id' => $role_id,
                ':id' => $id
            ]);
        }

        header("Location: index.php?updated=1");
        exit;
    } catch (PDOException $e) {
        $msg = ($e->getCode() == 23000) ? "That email address is already registered" : $e->getMessage();
        echo "<div class='alert alert-danger'>" . e($msg) . "</div>";
        // keep the form pre-filled with what the user just typed
        $user = ['first_name' => $first_name, 'last_name' => $last_name, 'email' => $email, 'role_id' => $role_id];
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'>" . e($e->getMessage()) . "</div>";
        $user = ['first_name' => $first_name, 'last_name' => $last_name, 'email' => $email, 'role_id' => $role_id];
    }
}
?>

<h3>Edit User</h3>

<form method="POST">

    <!-- First Name -->
    <div class="mb-2">
        <input name="first_name" class="form-control"
            value="<?= e($user['first_name']) ?>" required>
    </div>

    <!-- Last Name -->
    <div class="mb-2">
        <input name="last_name" class="form-control"
            value="<?= e($user['last_name']) ?>" required>
    </div>

    <!-- Email -->
    <div class="mb-2">
        <input name="email" type="email" class="form-control"
            value="<?= e($user['email']) ?>" required>
    </div>

    <!-- Password -->
    <div class="mb-2">
        <input name="password" type="password" class="form-control"
            placeholder="Leave blank to keep current password">
    </div>

    <!-- Role -->
    <div class="mb-2">
        <select name="role_id" class="form-control">
            <?php foreach ($roles as $r): ?>
                <option value="<?= $r['id'] ?>"
                    <?= $user['role_id'] == $r['id'] ? 'selected' : '' ?>>
                    <?= e($r['role_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button class="btn btn-primary">Update User</button>

</form>

<?php
$content = ob_get_clean();
include '../layout.php';
?>


