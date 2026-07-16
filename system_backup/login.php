<?php
// Buffer output so header("Location: ...") below still works even though
// HTML has already started printing before the login check runs.
ob_start();
//include '../init.php';
require_once __DIR__ . '/../init.php';

// Already logged in? Skip the form and go straight to the dashboard.
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MHPTS | Log in</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= SYS_URL ?>assest/plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="<?= SYS_URL ?>assest/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= SYS_URL ?>assest/dist/css/adminlte.min.css">
    <!-- Custom Admin Theme -->
    <link rel="stylesheet" href="<?= SYS_URL ?>assest/css/admin-theme.css">
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo">
            <img src="<?= SYS_URL ?>assest/dist/img/mhptslogo.png" alt="" width="200">
        </div>
        <!-- /.login-logo -->
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Sign in to start your session</p>

                <?php
                    
                
                $conn = dbConnect();

                if ($_POST) {
                    $email = trim($_POST['email'] ?? '');
                    $password = $_POST['password'] ?? '';

                    // Join with roles so we get the real role name (the users
                    // table has no "user_role" column, only role_id)
                    $stmt = $conn->prepare("
                        SELECT u.*, r.role_name
                        FROM users u
                        JOIN roles r ON u.role_id = r.id
                        WHERE u.email = :email
                    ");
                    $stmt->bindParam(':email', $email);
                    $stmt->execute();


                    $user = $stmt->fetch(PDO::FETCH_ASSOC);     



                    if ($user && password_verify($password, $user['password'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['name'] = $user['first_name'] . " " . $user['last_name'];
                        $_SESSION['role'] = $user['role_name'];
                        $_SESSION['role_id'] = $user['role_id'];

                        header("Location: index.php");
                        exit;
                    } else {
                        echo "<div class='alert alert-danger'>Invalid email or password</div>";
                    }
                }
                ?>

                <form method="POST">
                    <input name="email" class="form-control mb-2" placeholder="Email">
                    <input name="password" type="password" class="form-control mb-2" placeholder="Password">
                    <button class="btn btn-primary">Login</button>
                </form>




                <p class="mb-1">
                    <a href="<?= SYS_URL ?>forgot-password.html">I forgot my password</a>
                </p>

            </div>
            <!-- /.login-card-body -->
        </div>
    </div>
    <!-- /.login-box -->

    <!-- jQuery -->
    <script src="<?= SYS_URL ?>assest/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="<?= SYS_URL ?>assest/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="<?= SYS_URL ?>assest/dist/js/adminlte.min.js"></script>
</body>

</html>
<?php ob_end_flush(); ?>

