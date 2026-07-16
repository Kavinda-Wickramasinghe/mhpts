<?php
ob_start();
include '../../init.php';
requireLogin();

if (!hasPermission('users/create.php')) {
    die("Access Denied");
}

$conn = dbConnect();
// Load roles
$roles = $conn->query("SELECT * FROM roles")->fetchAll(PDO::FETCH_ASSOC);

$errors = [];

if ($_POST) {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $role_id    = $_POST['role_id'] ?? '';

    if ($first_name === '' || $last_name === '' || $email === '' || $password === '' || $role_id === '') {
        $errors[] = "All fields are required";
    }

    if (!$errors) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(first_name, last_name, email, password, role_id)
                VALUES(:fname, :lname, :email, :password, :role_id)";

        try {
            $stmt = $conn->prepare($sql);

            $stmt->bindParam(':fname', $first_name);
            $stmt->bindParam(':lname', $last_name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashed);
            $stmt->bindParam(':role_id', $role_id);

            $stmt->execute();

            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            // Most likely a duplicate email (UNIQUE constraint)
            if ($e->getCode() == 23000) {
                $errors[] = "That email address is already registered";
            } else {
                $errors[] = "Could not create user: " . $e->getMessage();
            }
        }
    }
}
?>


<h3>Create User</h3>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endforeach; ?>


<form method="POST">
    <input name="first_name" class="form-control mb-2" placeholder="First Name"
        value="<?= e($_POST['first_name'] ?? '') ?>" required>
    <input name="last_name" class="form-control mb-2" placeholder="Last Name"
        value="<?= e($_POST['last_name'] ?? '') ?>" required>
    <input name="email" type="email" class="form-control mb-2" placeholder="Email"
        value="<?= e($_POST['email'] ?? '') ?>" required>
    <input name="password" type="password" class="form-control mb-2" placeholder="Password" required>


    <select name="role_id" class="form-control mb-2">
        <?php foreach ($roles as $r): ?>
            <option value="<?= $r['id'] ?>" <?= (isset($_POST['role_id']) && $_POST['role_id'] == $r['id']) ? 'selected' : '' ?>>
                <?= e($r['role_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>


    <button class="btn btn-success">Save</button>
</form>

<?php
$content = ob_get_clean();
include '../layout.php';
?>
