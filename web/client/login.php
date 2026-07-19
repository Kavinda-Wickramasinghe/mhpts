<?php

include __DIR__ . '/../../init.php';

$pdo = dbconnect();

$error = '';

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = :email";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    $customer = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($customer) {
        if (password_verify($password, $customer['password'])) {
            // Set standard session keys used across the app
            $_SESSION['user_id'] = $customer['id'];
            $_SESSION['first_name'] = $customer['first_name'] ?? '';
            $_SESSION['email'] = $customer['email'];
            $_SESSION['role_id'] = $customer['role_id'] ?? 4; // default to client

            header("Location: ../booking/search.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found with this email address.";
    }
}
?>

<form method="POST">

    <h3>Client Login</h3>

    <?php if (!empty($error)) : ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="mb-3">
        <label>Email</label>
        <input
            type="email"
            name="email"
            class="form-control"
            value="<?= isset($email) ? htmlspecialchars($email) : '' ?>"
            required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input
            type="password"
            name="password"
            class="form-control"
            required>
    </div>

    <button type="submit" name="login" class="btn btn-primary">
        Login
    </button>

</form>
