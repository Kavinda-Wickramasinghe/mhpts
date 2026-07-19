<?php
ob_start();
session_start();

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../function.php';

$error = '';
$success = '';

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_user_id'])) {
    header('Location: ' . SYS_URL . 'dashboard.php');
    exit;
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (!$email || !$password) {
        $error = 'Please provide email and password';
    } else {
        $conn = dbConnect();
        $stmt = $conn->prepare("
            SELECT u.id, u.first_name, u.last_name, u.password, u.role_id, u.status, r.role_name 
            FROM users u
            JOIN roles r ON u.role_id = r.id
            WHERE u.email = :email
        ");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && $user['status'] === 'Active' && in_array(strtolower($user['role_name']), ['admin', 'receptionist'], true) && password_verify($password, $user['password'])) {
            // Set session
            session_regenerate_id(true);
            $_SESSION['admin_user_id'] = $user['id'];
            $_SESSION['admin_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['admin_role'] = $user['role_name'];
            $_SESSION['admin_role_id'] = $user['role_id'];
            $_SESSION['is_system_admin'] = strcasecmp($user['role_name'], 'Admin') === 0;
            
            header('Location: ' . SYS_URL . 'dashboard.php');
            exit;
        } else {
            $error = 'Invalid email or password';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MHPTS Admin - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #56b8e6;
            --secondary-color: #17283b;
            --light-bg: #f6fcfe;
            --text-color: #333333;
        }
        
        body {
            background: linear-gradient(135deg, var(--light-bg) 0%, #ffffff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Roboto', sans-serif;
        }
        
        .login-container {
            width: 100%;
            max-width: 400px;
        }
        
        .login-card {
            border: none;
            border-top: 4px solid var(--primary-color);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        
        .login-header {
            text-align: center;
            padding: 30px 0 20px;
            background: linear-gradient(135deg, var(--secondary-color) 0%, #254160 100%);
            border-radius: 8px 8px 0 0;
            color: white;
        }
        
        .login-header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 28px;
        }
        
        .login-header p {
            margin: 5px 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        
        .form-control {
            border: 1px solid rgba(86, 184, 230, 0.3);
            border-radius: 4px;
            padding: 10px 15px;
            font-size: 14px;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(86, 184, 230, 0.25);
        }
        
        .btn-login {
            background-color: var(--primary-color);
            border: none;
            color: white;
            font-weight: 600;
            padding: 10px;
            width: 100%;
            border-radius: 4px;
            margin-top: 10px;
        }
        
        .btn-login:hover {
            background-color: #4299c9;
            color: white;
        }
        
        .alert {
            border-left: 4px solid;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .alert-danger {
            background-color: rgba(220, 53, 69, 0.1);
            border-color: #dc3545;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card card">
            <div class="login-header">
                <h2>MHPTS Admin</h2>
                <p>Mental Health Support System</p>
            </div>
            
            <div class="card-body p-4">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" style="color: var(--secondary-color); font-weight: 600;">Email Address</label>
                        <input type="email" class="form-control" name="email" placeholder="admin@mhpts.com" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" style="color: var(--secondary-color); font-weight: 600;">Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-login">Sign In</button>
                </form>
                
                <hr style="margin: 20px 0; border-color: rgba(0,0,0,0.1);">
                
                <div style="text-align: center; font-size: 13px; color: var(--text-color);">
                    <p style="margin: 0;">Demo Credentials:</p>
                    <p style="margin: 5px 0; font-family: monospace; background: var(--light-bg); padding: 10px; border-radius: 4px;">
                        Email: admin@mhpts.com<br>
                        Password: AdminPass123
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>
