<?php
include __DIR__ . '/../init.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $conn = dbconnect();
    $stmt = $conn->prepare("SELECT u.id,u.first_name,u.last_name,u.password,u.role_id,u.status,r.role_name FROM users u JOIN roles r ON r.id=u.role_id WHERE u.email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && $user['status'] === 'Active' && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['role_id'] = $user['role_id'];
        $_SESSION['role_name'] = $user['role_name'];

        if (in_array((int)$user['role_id'], [1, 3], true)) {
            $_SESSION['admin_user_id'] = $user['id'];
            $_SESSION['admin_name'] = trim($user['first_name'] . ' ' . $user['last_name']);
            $_SESSION['admin_role'] = $user['role_name'];
            $_SESSION['admin_role_id'] = $user['role_id'];
            header('Location: ' . SYS_URL . 'dashboard.php');
        } elseif ((int)$user['role_id'] === 2) {
            $profile = $conn->prepare('SELECT id FROM counselors WHERE user_id=?');
            $profile->execute([$user['id']]);
            $_SESSION['counselor_id'] = (int)$profile->fetchColumn();
            header('Location: ' . WEB_URL . 'counselor/dashboard.php');
        } else {
            header('Location: ' . WEB_URL . 'client/dashboard.php');
        }
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login - MHPTS</title>
  <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-5">
      <div class="card shadow">
        <div class="card-body p-5">
          <h3 class="text-center mb-4">Login to MHPTS</h3>

          <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
          <?php endif; ?>

          <form method="POST">
            <?= csrf_field() ?>
            <div class="mb-3">
              <label>Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
          </form>

          <div class="text-center mt-3">
            <a href="client/register.php">Don't have an account? Register</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
