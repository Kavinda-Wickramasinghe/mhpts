<?php
ob_start();
include '../../init.php';
/*if (!hasPermission('users/edit.php')) {
    die("Access Denied");
}
*/
$conn = dbConnect();

// 🔹 Get counselor ID
$id = $_GET['id'] ?? null;

if (!$id) {
    die("Invalid Counselor ID");
}

// 🔹 Load counselor data
$stmt = $conn->prepare("SELECT * FROM counselors WHERE id = ?");
$stmt->execute([$id]);
$counselor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$counselor) {
    die("Counselor not found");
}

// 🔹 Load roles
$roles = $conn->query("SELECT * FROM roles")->fetchAll(PDO::FETCH_ASSOC);

// 🔹 UPDATE LOGIC
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Removed extract($_POST) for security. Explicitly map variables instead:
    $first_name = $_POST['first_name'] ?? '';
    $last_name  = $_POST['last_name'] ?? '';
    $email      = $_POST['email'] ?? '';
    $password   = $_POST['password'] ?? '';
    $role_id    = $_POST['role_id'] ?? '';

    try {

        // 🔹 If password entered → hash it
        if (!empty($password)) {
            $password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "UPDATE counselors SET
                        first_name = :fname,
                        last_name = :lname,
                        email = :email,
                        password = :password,
                        role_id = :role_id
                    WHERE id = :counselorid";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ':fname' => $first_name,
                ':lname' => $last_name,
                ':email' => $email,
                ':password' => $password,
                ':role_id' => $role_id,
                ':id' => $id
            ]);
        } else {
            // 🔹 FIX: Changed 'users' back to 'counselors'
            $sql = "UPDATE counselors SET
                        first_name = :fname,
                        last_name = :lname,
                        email = :email,
                        role_id = :role_id
                    WHERE id = :counselorid";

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
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'>" . $e->getMessage() . "</div>";
    }
}
?>

<h3>Edit Counselor</h3>

<form method="POST" action="?id=<?= htmlspecialchars($id) ?>">

    <div class="mb-2">
        <label>First Name</label>
        <input name="first_name" class="form-control"
            value="<?= htmlspecialchars($counselor['first_name']) ?>" required>
    </div>

    <div class="mb-2">
        <label>Last Name</label>
        <input name="last_name" class="form-control"
            value="<?= htmlspecialchars($counselor['last_name']) ?>" required>
    </div>

    <div class="mb-2">
        <label>Email</label>
        <input name="email" type="email" class="form-control"
            value="<?= htmlspecialchars($counselor['email']) ?>" required>
    </div>

    <div class="mb-2">
        <label>Password</label>
        <input name="password" type="password" class="form-control"
            placeholder="Leave blank to keep current password">
    </div>

    <div class="mb-2">
        <label>Role</label>
        <select name="role_id" class="form-control">
            <?php foreach ($roles as $r): ?>
                <option value="<?= $r['id'] ?>"
                    <?= $counselor['id'] == $r['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($r['role_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button class="btn btn-primary">Update Counselor</button>

</form>

<?php
$content = ob_get_clean();
include '../layout.php';
?>