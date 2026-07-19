<?php
ob_start();
include __DIR__ . '/../init.php';

// Handle form submission (basic example)
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message_text = trim($_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($message_text)) {
        // Here you can add email sending logic later
        // For now, we'll just show a success message
        $message = '<div class="alert alert-success">Thank you! Your message has been received. We will get back to you soon.</div>';
    } else {
        $message = '<div class="alert alert-danger">Please fill in all required fields.</div>';
    }
}
?>

<!-- ======= Contact Section ======= -->
<section id="contact" class="contact section">

  <div class="container section-title" data-aos="fade-up">
    <h2>Contact Us</h2>
    <p>We are here to support you. Reach out to us anytime.</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">

      <!-- Contact Info -->
      <div class="col-lg-6">
        <div class="row">
          <div class="col-md-12">
            <div class="info-item d-flex align-items-center" data-aos="fade-up" data-aos-delay="200">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Address</h3>
                <p>University of Colombo School of Computing<br>Colombo 07, Sri Lanka</p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="info-item d-flex align-items-center" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email Us</h3>
                <p><a href="mailto:support@mhpts.com">support@mhpts.com</a></p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="info-item d-flex align-items-center" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Call Us</h3>
                <p><a href="tel:+94112581245">+94 11 258 1245</a></p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-6">
        <?php echo $message; ?>

        <form action="contact.php" method="POST" class="php-email-form">
          <div class="row">
            <div class="col-md-6 form-group">
              <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            </div>
            <div class="col-md-6 form-group mt-3 mt-md-0">
              <input type="email" name="email" class="form-control" placeholder="Your Email" required>
            </div>
          </div>

          <div class="form-group mt-3">
            <input type="text" name="subject" class="form-control" placeholder="Subject" required>
          </div>

          <div class="form-group mt-3">
            <textarea name="message" class="form-control" rows="5" placeholder="How can we help you?" required></textarea>
          </div>

          <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary">Send Message</button>
          </div>
        </form>
      </div>

    </div>
  </div>

</section><!-- End Contact Section -->

<?php
$content = ob_get_clean();
include 'layout.php';
?>
