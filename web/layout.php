<?php
/**
 * layout.php - Public Layout for MHPTS
 * Main layout used across public pages
 */
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= e($page_title ?? 'MHPTS - Mental Health Support & Progress Tracking') ?></title>
  <meta name="description" content="Professional mental health support and progress tracking system.">
  <meta name="keywords" content="mental health, counseling, therapy, progress tracking, Sri Lanka">

  <!-- Favicons -->
  <link href="/assets/img/favicon.png" rel="icon">
  <link href="/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS -->
  <link href="/assets/css/main.css" rel="stylesheet">

</head>

<body class="index-page">

  <!-- ======= Header ======= -->
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="/index.php" class="logo d-flex align-items-center">
        <h1 class="sitename">MHPTS</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <?php $activePage = basename($_SERVER['SCRIPT_NAME'] ?? ''); ?>
          <li><a href="<?= WEB_URL ?>index.php" class="<?= $activePage === 'index.php' ? 'active' : '' ?>">Home</a></li>
          <li><a href="<?= WEB_URL ?>about.php" class="<?= $activePage === 'about.php' ? 'active' : '' ?>">About</a></li>
          <li><a href="<?= WEB_URL ?>services.php" class="<?= $activePage === 'services.php' ? 'active' : '' ?>">Services</a></li>
          <li><a href="<?= WEB_URL ?>counselors.php" class="<?= $activePage === 'counselors.php' ? 'active' : '' ?>">Counselors</a></li>
          <li><a href="<?= WEB_URL ?>resources.php" class="<?= $activePage === 'resources.php' ? 'active' : '' ?>">Resources</a></li>
          <li><a href="<?= WEB_URL ?>contact.php" class="<?= $activePage === 'contact.php' ? 'active' : '' ?>">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <div class="d-flex align-items-center gap-2">
        <?php if (isset($_SESSION['user_id'])): ?>
          <?php $dashboardUrl = in_array((int)($_SESSION['role_id'] ?? 0), [1, 3], true) ? SYS_URL . 'dashboard.php' : WEB_URL . 'dashboard.php'; ?>
          <a href="<?= e($dashboardUrl) ?>" class="btn btn-primary">Dashboard</a>
          <a href="/logout.php" class="btn btn-outline-danger">Logout</a>
        <?php else: ?>
          <a href="/login.php" class="btn btn-outline-light">Login</a>
          <a href="/client/register.php" class="btn btn-primary">Register</a>
        <?php endif; ?>
        <a href="<?= SYS_URL ?>login.php" class="btn btn-outline-secondary">Admin Login</a>
      </div>

    </div>
  </header>

  <!-- Main Content -->
  <main <?php if (basename($_SERVER['PHP_SELF']) === 'dashboard.php') echo 'class="main-content"'; ?>>
    <?php if (isset($_SESSION['flash'])): ?><div class="container pt-3"><?php flash_message(); ?></div><?php endif; ?>
    <?= $content ?? '' ?>
  </main>

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer light-background">
    <div class="footer-top">
      <div class="container">
        <div class="row gy-4">

          <div class="col-lg-5 col-md-12 footer-about">
            <a href="<?= WEB_URL ?>index.php" class="logo d-flex align-items-center">
              <span class="sitename">MHPTS</span>
            </a>
            <p>Providing compassionate, confidential, and technology-enabled mental health support to individuals and communities.</p>
            <div class="social-links d-flex mt-4">
              <a href="#"><i class="bi bi-facebook"></i></a>
              <a href="#"><i class="bi bi-instagram"></i></a>
              <a href="#"><i class="bi bi-linkedin"></i></a>
            </div>
          </div>

          <div class="col-lg-2 col-6 footer-links">
            <h4>Quick Links</h4>
            <ul>
              <li><a href="<?= WEB_URL ?>index.php">Home</a></li>
              <li><a href="<?= WEB_URL ?>about.php">About Us</a></li>
              <li><a href="<?= WEB_URL ?>services.php">Services</a></li>
              <li><a href="<?= WEB_URL ?>counselors.php">Our Counselors</a></li>
            </ul>
          </div>

          <div class="col-lg-2 col-6 footer-links">
            <h4>Support</h4>
            <ul>
              <li><a href="<?= WEB_URL ?>counselors.php">Find a Counselor</a></li>
              <li><a href="<?= WEB_URL ?>resources.php">Self-Help Resources</a></li>
              <li><a href="<?= WEB_URL ?>contact.php">FAQs</a></li>
              <li><a href="<?= WEB_URL ?>contact.php">Contact Us</a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
            <h4>Contact Us</h4>
            <p>University of Colombo School of Computing</p>
            <p>Colombo, Sri Lanka</p>
            <p class="mt-4"><strong>Phone:</strong> <span>+94 11 258 1245</span></p>
            <p><strong>Email:</strong> <span>support@mhpts.com</span></p>
          </div>

        </div>
      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <strong>MHPTS</strong> <span>All Rights Reserved</span> <?= date("Y") ?></p>
      <div class="credits">
        Developed by <strong>B.A. Thakshara</strong> (Index No: 2002205)
      </div>
    </div>
  </footer>

  <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
  </a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="/assets/vendor/aos/aos.js"></script>
  <script src="/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="/assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="/assets/js/main.js"></script>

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
