<?php
/**
 * layout-dashboard.php - Dashboard Layout for MHPTS
 * Used for authenticated users (Client, Counselor, Admin, etc.)
 */

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (!isset($_SESSION['user_id'])) {
  header('Location: ' . WEB_URL . 'login.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>MHPTS - Dashboard</title>

  <!-- Favicons -->
  <link href="/assets/img/favicon.png" rel="icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- Vendor CSS -->
  <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="/assets/vendor/aos/aos.css" rel="stylesheet">

  <!-- Dashboard CSS -->
  <link href="/assets/css/dashboard.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Roboto', sans-serif;
    }
    .sidebar {
      min-height: 100vh;
      background: #2c3e50;
      color: #ecf0f1;
    }
    .nav-link {
      color: #bdc3c7;
      padding: 12px 20px;
      border-radius: 4px;
    }
    .nav-link:hover, .nav-link.active {
      background: #34495e;
      color: white;
    }
    .main-content {
      min-height: 100vh;
      min-width: 0;
    }
    @media (max-width: 767px) {
      .d-flex:has(> .sidebar) {
        flex-wrap: wrap;
      }
      .sidebar {
        width: 100% !important;
        min-height: auto;
      }
      .sidebar .nav {
        flex-direction: row !important;
        flex-wrap: nowrap;
        overflow-x: auto;
        padding-bottom: 4px;
      }
      .sidebar .nav-item {
        flex: 0 0 auto;
        margin: 0 !important;
      }
      .main-content {
        width: 100%;
      }
    }
  </style>
</head>
<body>

  <div class="d-flex">
    
    <!-- ======= Sidebar ======= -->
    <div class="sidebar p-3" style="width: 260px;">
      <a href="<?= WEB_URL ?>index.php" class="d-flex align-items-center mb-4 text-white text-decoration-none">
        <h4 class="sitename">MHPTS</h4>
      </a>

      <ul class="nav flex-column">
        <li class="nav-item mb-1">
          <a href="<?= WEB_URL ?>dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
            <i class="bi bi-house"></i> Dashboard
          </a>
        </li>
        <li class="nav-item mb-1">
          <a href="<?= WEB_URL ?>book-session.php" class="nav-link">
            <i class="bi bi-calendar-plus"></i> Book Session
          </a>
        </li>
        <li class="nav-item mb-1">
          <a href="<?= WEB_URL ?>my-progress.php" class="nav-link">
            <i class="bi bi-graph-up"></i> My Progress
          </a>
        </li>
        <li class="nav-item mb-1">
          <a href="<?= WEB_URL ?>tasks.php" class="nav-link">
            <i class="bi bi-list-task"></i> Tasks
          </a>
        </li>
        <li class="nav-item mb-1">
          <a href="<?= WEB_URL ?>resources.php" class="nav-link">
            <i class="bi bi-book"></i> Resources
          </a>
        </li>

        <?php if ($_SESSION['role_id'] == 2): // Counselor ?>
        <li class="nav-item mt-3">
          <a href="<?= WEB_URL ?>counselor/dashboard.php" class="nav-link">
            <i class="bi bi-people"></i> Counselor Overview
          </a>
        </li>
        <?php endif; ?>

        <li class="nav-item mt-5">
          <a href="<?= WEB_URL ?>logout.php" class="nav-link text-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
          </a>
        </li>
      </ul>
    </div>

    <!-- ======= Main Content ======= -->
    <div class="flex-grow-1 main-content">
      
      <!-- Top Navbar -->
      <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4 py-3">
        <div class="container-fluid">
          <h5 class="mb-0 text-secondary">
            <?= ucfirst($_SESSION['role_name'] ?? 'Dashboard') ?>
          </h5>
          
          <div class="d-flex align-items-center">
            <span class="me-3 text-muted">
              Hello, <strong><?= e($_SESSION['first_name'] ?? 'User') ?></strong>
            </span>
            <a href="<?= WEB_URL ?>logout.php" class="btn btn-outline-danger btn-sm">
              <i class="bi bi-box-arrow-right"></i> Logout
            </a>
          </div>
        </div>
      </nav>

      <!-- Page Content -->
      <div class="p-4">
        <?= $content ?? '<div class="alert alert-info">Welcome to your dashboard.</div>' ?>
      </div>

    </div>
  </div>

  <!-- Scripts -->
  <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="/assets/vendor/aos/aos.js"></script>
  <script>
    AOS.init();
  </script>
  <script>
    (function(){
      function updateHeaderHeight(){
        var header = document.getElementById('header');
        if(!header) return;
        var h = Math.ceil(header.getBoundingClientRect().height);
        document.documentElement.style.setProperty('--header-height', h + 'px');
      }
      updateHeaderHeight();
      window.addEventListener('resize', updateHeaderHeight);

      function checkScrolled(){
        var threshold = 10;
        if(window.scrollY > threshold){
          document.body.classList.add('scrolled');
        } else {
          document.body.classList.remove('scrolled');
        }
      }
      checkScrolled();
      window.addEventListener('scroll', checkScrolled);
    })();
  </script>
</body>
</html>
