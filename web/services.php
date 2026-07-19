<?php
ob_start();
include __DIR__ . '/../init.php';
?>

<section class="services section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Our Services</h2>
    <p>Professional mental health support tailored to your needs</p>
  </div>

  <div class="container">
    <div class="row gy-4">

      <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="card h-100">
          <div class="card-body">
            <h4>Individual Counseling</h4>
            <p>One-on-one confidential sessions with experienced counselors.</p>
            <strong>Rs. 3,000 / session</strong>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100">
          <div class="card-body">
            <h4>Online Counseling</h4>
            <p>Convenient virtual sessions from the comfort of your home.</p>
            <strong>Rs. 2,500 / session</strong>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100">
          <div class="card-body">
            <h4>Stress Management</h4>
            <p>Specialized sessions for stress, anxiety, and emotional regulation.</p>
            <strong>Rs. 2,500 / session</strong>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>
