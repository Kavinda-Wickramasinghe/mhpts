<?php
/**
 * Admin Header/Navigation Layout
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' - ' : '' ?>MHPTS Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #56b8e6;
            --secondary-color: #17283b;
            --light-bg: #f6fcfe;
            --text-color: #333333;
            --border-color: #e0e0e0;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f5f5;
            color: var(--text-color);
        }
        
        /* Navbar */
        .navbar {
            background-color: #ffffff;
            border-bottom: 2px solid var(--border-color);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--secondary-color) !important;
            font-size: 20px;
        }
        
        .nav-link {
            color: var(--text-color) !important;
            margin-left: 10px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--primary-color) !important;
        }
        
        .nav-link.active {
            color: var(--primary-color) !important;
            border-bottom: 3px solid var(--primary-color);
        }
        
        /* Sidebar */
        .sidebar {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #254160 100%);
            min-height: calc(100vh - 60px);
            padding: 20px 0;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            padding: 10px 20px;
            border-left: 3px solid transparent;
            margin: 0;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link:hover {
            background-color: rgba(86, 184, 230, 0.2) !important;
            color: #ffffff !important;
            border-left-color: var(--primary-color) !important;
        }
        
        .sidebar .nav-link.active {
            background-color: rgba(86, 184, 230, 0.15);
            color: #ffffff !important;
            border-left-color: var(--primary-color) !important;
        }
        
        .sidebar-title {
            color: rgba(255, 255, 255, 0.6);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 15px 20px 10px;
            margin-top: 10px;
        }
        
        /* Main Content */
        .main-content {
            padding: 30px;
        }
        
        .page-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--border-color);
        }
        
        .page-header h1 {
            color: var(--secondary-color);
            font-weight: 700;
            margin: 0;
        }
        
        .page-header p {
            color: #999999;
            margin: 5px 0 0;
        }
        
        /* Cards */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .card-header {
            background-color: var(--light-bg);
            border-bottom: 2px solid var(--primary-color);
            color: var(--secondary-color);
            font-weight: 600;
            border-radius: 8px 8px 0 0;
        }
        
        /* Tables */
        .table {
            margin: 0;
        }
        
        .table thead th {
            background-color: var(--light-bg);
            color: var(--secondary-color);
            border-color: var(--border-color);
            border-top: 2px solid var(--primary-color);
            font-weight: 600;
            padding: 15px;
        }
        
        .table tbody tr {
            border-color: var(--border-color);
        }
        
        .table tbody tr:hover {
            background-color: rgba(86, 184, 230, 0.05);
        }
        
        .table td {
            padding: 15px;
            color: var(--text-color);
            vertical-align: middle;
        }
        
        /* Buttons */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            background-color: #4299c9;
            border-color: #4299c9;
            color: white;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }
        
        /* Forms */
        .form-control {
            border: 1px solid rgba(86, 184, 230, 0.3);
            border-radius: 4px;
            padding: 10px 15px;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(86, 184, 230, 0.25);
        }
        
        .form-label {
            color: var(--secondary-color);
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        /* Alerts */
        .alert {
            border-left: 4px solid;
            border-radius: 4px;
        }
        
        .alert-danger {
            background-color: rgba(220, 53, 69, 0.1);
            border-color: #dc3545;
            color: #721c24;
        }
        
        .alert-success {
            background-color: rgba(40, 167, 69, 0.1);
            border-color: #28a745;
            color: #155724;
        }
        
        .alert-warning {
            background-color: rgba(255, 193, 7, 0.1);
            border-color: #ffc107;
            color: #856404;
        }
        
        /* User Menu */
        .user-menu {
            color: var(--text-color);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        
        .user-menu:hover {
            color: var(--primary-color);
        }
        
        /* Status Badge */
        .badge {
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 12px;
        }
        
        .badge-success {
            background-color: rgba(40, 167, 69, 0.1);
            color: #155724;
        }
        
        .badge-danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: #721c24;
        }
        
        .badge-info {
            background-color: rgba(86, 184, 230, 0.1);
            color: #0c5460;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
                overflow-x: auto;
                padding: 8px 0;
            }
            .sidebar .nav {
                flex-direction: row !important;
                flex-wrap: nowrap;
            }
            .sidebar .nav-link {
                white-space: nowrap;
                border-left: 0 !important;
                border-bottom: 3px solid transparent;
            }
            .sidebar-title {
                display: none;
            }
            .main-content {
                padding: 20px 14px;
            }
            .table {
                min-width: 680px;
            }
            .card-body {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= SYS_URL ?>dashboard.php">
                <i class="fas fa-heart"></i> MHPTS Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= WEB_URL ?>index.php" target="_blank" rel="noopener">
                            <i class="fas fa-globe"></i> Public Site
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= SYS_URL ?>dashboard.php">
                            <i class="fas fa-chart-line"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="<?= SYS_URL ?>profile.php"><i class="fas fa-user"></i> Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= SYS_URL ?>logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 sidebar">
                <div class="nav flex-column">
                    <div class="sidebar-title"><i class="fas fa-gears"></i> Management</div>
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : '' ?>" href="<?= SYS_URL ?>users.php">
                        <i class="fas fa-users"></i> Users
                    </a>
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'counselors.php' ? 'active' : '' ?>" href="<?= SYS_URL ?>counselors.php">
                        <i class="fas fa-user-tie"></i> Counselors
                    </a>
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'schedules.php' ? 'active' : '' ?>" href="<?= SYS_URL ?>schedules.php">
                        <i class="fas fa-calendar-alt"></i> Schedules
                    </a>
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'case-assignments.php' ? 'active' : '' ?>" href="<?= SYS_URL ?>case-assignments.php">
                        <i class="fas fa-link"></i> Case Assignments
                    </a>
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'clients.php' ? 'active' : '' ?>" href="<?= SYS_URL ?>clients.php">
                        <i class="fas fa-users"></i> Clients
                    </a>
                    
                    <div class="sidebar-title"><i class="fas fa-cog"></i> Settings</div>
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'roles.php' ? 'active' : '' ?>" href="<?= SYS_URL ?>roles.php">
                        <i class="fas fa-lock"></i> Roles
                    </a>
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'modules.php' ? 'active' : '' ?>" href="<?= SYS_URL ?>modules.php">
                        <i class="fas fa-cube"></i> Modules
                    </a>
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'permissions.php' ? 'active' : '' ?>" href="<?= SYS_URL ?>permissions.php">
                        <i class="fas fa-key"></i> Permissions
                    </a>
                </div>
            </nav>
            
            <!-- Main Content -->
            <main class="col-md-10 main-content">
