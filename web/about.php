<?php
ob_start();
include __DIR__ . '/../init.php';
?>

<!-- ======= About Section ======= -->
<section id="about" class="about section">

  <div class="container">

    <div class="row gy-4" data-aos="fade-up" data-aos-delay="100">
      <div class="col-lg-5">
        <img src="/assets/img/about.jpg" class="img-fluid" alt="Mental Health Support">
      </div>

      <div class="col-lg-7" data-aos="fade-up" data-aos-delay="200">
        <div class="content">
          <h3>About MHPTS</h3>
          <p>
            The <strong>Mental Health Support and Progress Tracking System (MHPTS)</strong> is a comprehensive web-based platform 
            designed to bridge the gap between individuals seeking mental health support and qualified counselors in Sri Lanka.
          </p>
          <p>
            Our mission is to make professional mental health care more accessible, confidential, and effective through modern technology. 
            We provide tools for session booking, progress tracking, task management, and emotional wellness resources.
          </p>

          <ul>
            <li><i class="bi bi-check-circle-fill"></i> <span>Confidential and secure counseling sessions</span></li>
            <li><i class="bi bi-check-circle-fill"></i> <span>Real-time progress tracking and reporting</span></li>
            <li><i class="bi bi-check-circle-fill"></i> <span>Easy appointment booking system</span></li>
            <li><i class="bi bi-check-circle-fill"></i> <span>Personalized emotional support resources</span></li>
            <li><i class="bi bi-check-circle-fill"></i> <span>Task and activity management for recovery</span></li>
          </ul>
        </div>
      </div>
    </div>

  </div>
</section><!-- End About Section -->

<!-- ======= Our Vision & Mission ======= -->
<section class="vision-mission section light-background">
  <div class="container">
    <div class="row gy-5">

      <div class="col-lg-6" data-aos="fade-up">
        <div class="card h-100">
          <div class="card-body">
            <h4><i class="bi bi-eye"></i> Our Vision</h4>
            <p>A society where mental health support is easily accessible, stigma-free, and supported by technology for better outcomes.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100">
          <div class="card-body">
            <h4><i class="bi bi-target"></i> Our Mission</h4>
            <p>To empower individuals through professional counseling, continuous progress monitoring, and a supportive digital ecosystem that promotes mental wellness.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Additional Info -->
<div class="container my-5">
  <h2 class="text-center mb-4">Why Choose MHPTS?</h2>
  <div class="row text-center">
    <div class="col-md-4">
      <i class="bi bi-shield-lock fs-1 text-primary"></i>
      <h5>100% Confidential</h5>
    </div>
    <div class="col-md-4">
      <i class="bi bi-graph-up fs-1 text-success"></i>
      <h5>Track Your Progress</h5>
    </div>
    <div class="col-md-4">
      <i class="bi bi-clock-history fs-1 text-info"></i>
      <h5>Flexible Scheduling</h5>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>
