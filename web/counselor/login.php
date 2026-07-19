<?php
/**
 * login.php - Counselor Login Page
 */

include __DIR__ . '/../../init.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = data_clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email)) {
        $error = "Email is required";
    } elseif (empty($password)) {
        $error = "Password is required";
    } else {
        try {
            $conn = dbconnect();

            // Lookup user by email and ensure role is Counselor (role_id = 2)
            $stmt = $conn->prepare(
              "SELECT u.id AS user_id, u.first_name, u.last_name, u.password, u.role_id, c.id AS counselor_id 
               FROM users u LEFT JOIN counselors c ON c.user_id = u.id 
               WHERE u.email = ? AND u.role_id = 2"
            );
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
              // Set session
              $_SESSION['user_id']    = $user['user_id'];
              $_SESSION['first_name'] = $user['first_name'];
              $_SESSION['role_id']    = $user['role_id'];
              if (!empty($user['counselor_id'])) {
                $_SESSION['counselor_id'] = $user['counselor_id'];
              }

              header("Location: dashboard.php");
              exit;
            } else {
              $error = "Invalid email or password.";
            }
        } catch (PDOException $e) {
            $error = "Login failed. Please try again later.";
        }
    }
}
?>

<?php include '../layout.php'; ?>

<div class="container py-5" style="max-width: 480px;">
  <div class="card shadow">
    <div class="card-body p-5">
      <h3 class="text-center mb-4">Counselor Login</h3>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>
      </form>

      <div class="text-center">
        <a href="coun_register.php">Don't have an account? Register as Counselor</a>
      </div>
    </div>
  </div>
</div>

<?php include '../layout.php'; ?>
