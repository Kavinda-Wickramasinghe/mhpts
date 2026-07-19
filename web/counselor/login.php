<?php
ob_start();
include __DIR__ . '/../../init.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . WEB_URL . 'counselor/dashboard.php');
    exit;
}

$page_title = 'Counselor Login - MHPTS';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Enter a valid email address and password.';
    } else {
        $conn = dbconnect();
        $stmt = $conn->prepare("SELECT u.id user_id,u.first_name,u.password,u.role_id,u.status,c.id counselor_id FROM users u JOIN counselors c ON c.user_id=u.id WHERE u.email=? AND u.role_id=2");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && $user['status'] === 'Active' && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['role_id'] = 2;
            $_SESSION['role_name'] = 'Counselor';
            $_SESSION['counselor_id'] = $user['counselor_id'];
            header('Location: ' . WEB_URL . 'counselor/dashboard.php'); exit;
        }
        $error = 'Invalid email or password.';
    }
}
?>
<section class="py-5 bg-light"><div class="container" style="max-width:520px"><div class="card shadow-sm border-0"><div class="card-body p-4 p-md-5"><h2 class="text-center mb-4">Counselor Login</h2><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?><form method="post"><?=csrf_field()?><div class="mb-3"><label class="form-label">Email address</label><input type="email" name="email" class="form-control" value="<?=e($_POST['email']??'')?>" required></div><div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div><button class="btn btn-primary w-100">Login</button></form><p class="text-center mt-3 mb-0"><a href="<?=WEB_URL?>counselor/coun_register.php">Register as a counselor</a></p></div></div></div></section>
<?php $content=ob_get_clean();include __DIR__.'/../layout.php'; ?>
