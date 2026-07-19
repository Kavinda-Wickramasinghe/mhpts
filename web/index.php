
<?php
ob_start();
include __DIR__ . '/../init.php';
?>

<main class="main">

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="hero section dark-background">
    <img src="/assets/img/hero-bg.jpg" alt="Mental Health Support" data-aos="fade-in">

    <div class="container">
      <div class="row justify-content-center text-center">
        <div class="col-xl-8">
          <h1 data-aos="fade-up">Your Mental Well-being Matters</h1>
          <p data-aos="fade-up" data-aos-delay="100" class="lead">
            Professional counseling support with progress tracking. Book sessions, monitor your journey, 
            and receive personalized care from qualified counselors.
          </p>
          <div class="d-flex justify-content-center gap-3" data-aos="fade-up" data-aos-delay="200">
            <a href="client/register.php" class="btn btn-primary btn-lg">Register as Client</a>
            <a href="counselor/coun_register.php" class="btn btn-outline-light btn-lg">Register as Counselor</a>
          </div>
        </div>
      </div>
    </div>
  </section><!-- End Hero Section -->

  <!-- ======= Why Us / About Section ======= -->
  <section id="why-us" class="why-us section">
    <div class="container">
      <div class="row g-0">
        <div class="col-xl-5 img-bg" data-aos="fade-up" data-aos-delay="100">
          <img src="/assets/img/pic1.jpg" alt="Mental Health Care" class="img-fluid">
        </div>

        <div class="col-xl-7 slides position-relative" data-aos="fade-up" data-aos-delay="200">
          <div class="swiper init-swiper">
            <script type="application/json" class="swiper-config">
              {
                "loop": true,
                "speed": 600,
                "autoplay": { "delay": 5000 },
                "slidesPerView": "auto",
                "centeredSlides": true,
                "pagination": { "el": ".swiper-pagination", "type": "bullets", "clickable": true }
              }
            </script>
            <div class="swiper-wrapper">

              <div class="swiper-slide">
                <div class="item">
                  <h3>Confidential & Secure</h3>
                  <p>Your privacy is our priority. All sessions and progress records are protected with industry-standard security.</p>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="item">
                  <h3>Progress Tracking</h3>
                  <p>Monitor your mental health journey with detailed progress reports and counselor feedback.</p>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="item">
                  <h3>Flexible Booking</h3>
                  <p>Book online or in-person sessions at your convenience with experienced counselors.</p>
                </div>
              </div>

            </div>
            <div class="swiper-pagination"></div>
          </div>
        </div>
      </div>
    </div>
  </section><!-- End Why Us Section -->

  <!-- ======= Services Section ======= -->
  <section id="services" class="services section">
    <div class="container section-title" data-aos="fade-up">
      <h2>Our Services</h2>
      <p>Comprehensive mental health support tailored to your needs</p>
    </div>

    <div class="container">
      <div class="row gy-4">

        <div class="col-lg-4 col-md-6 service-item" data-aos="fade-up" data-aos-delay="100">
          <div class="icon"><i class="bi bi-person-heart" style="color: #f57813;"></i></div>
          <h4>Individual Counseling</h4>
          <p>One-on-one sessions with qualified counselors for personal mental health support.</p>
          <a href="services.php" class="readmore">Learn More <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="col-lg-4 col-md-6 service-item" data-aos="fade-up" data-aos-delay="200">
          <div class="icon"><i class="bi bi-people" style="color: #15a04a;"></i></div>
          <h4>Family & Group Counseling</h4>
          <p>Support for families and groups facing collective challenges.</p>
          <a href="services.php" class="readmore">Learn More <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="col-lg-4 col-md-6 service-item" data-aos="fade-up" data-aos-delay="300">
          <div class="icon"><i class="bi bi-calendar-check" style="color: #d90769;"></i></div>
          <h4>Online Sessions</h4>
          <p>Convenient virtual counseling from anywhere.</p>
          <a href="services.php" class="readmore">Learn More <i class="bi bi-arrow-right"></i></a>
        </div>

      </div>
    </div>
  </section><!-- End Services Section -->

  <!-- ======= Featured Counselors ======= -->
  <section id="counselors" class="recent-posts section">
    <div class="container section-title" data-aos="fade-up">
      <h2>Our Counselors</h2>
      <p>Meet our experienced and compassionate professionals</p>
    </div>

    <div class="container">
      <div class="row gy-5">
        <!-- Example Counselor Card -->
        <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="post-box">
            <div class="post-img">
              <img src="/assets/img/uploads/6a1eed902bd7b6.39437627.jpg" class="img-fluid" alt="Counselor">
            </div>
            <h4>Mr. Saliya</h4>
            <p class="text-muted">Senior Counselor</p>
            <div class="mt-3">
              <a href="<?= WEB_URL ?>counselors.php" class="btn btn-primary me-2">View Counselors</a>
              <a href="book-session.php?counselor_id=1" class="btn btn-success">Book Now</a>
            </div>
          </div>
        </div>
        <!-- Add more counselors as needed -->
      </div>
    </div>
  </section>

  <!-- ======= Call to Action ======= -->
  <section id="call-to-action" class="call-to-action section dark-background">
    <div class="container">
      <div class="row justify-content-center text-center" data-aos="zoom-in">
        <div class="col-xl-8">
          <h3>Take the First Step Towards Better Mental Health</h3>
          <p>Start your journey today with confidential support and expert guidance.</p>
          <a href="client/register.php" class="cta-btn">Get Started Now</a>
        </div>
      </div>
    </div>
  </section>

</main>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>
