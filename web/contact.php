<?php
ob_start();
include __DIR__ . '/../init.php';

$page_title = 'Contact Us - MHPTS';
$notice = '';
$noticeType = 'success';
$old = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $old = [
        'name' => trim($_POST['name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'subject' => trim($_POST['subject'] ?? ''),
        'message' => trim($_POST['message'] ?? '')
    ];

    if ($old['name'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL) || $old['subject'] === '' || $old['message'] === '') {
        $notice = 'Please provide your name, a valid email address, subject, and message.';
        $noticeType = 'danger';
    } else {
        $notice = 'Thank you! Your message has been received. We will get back to you soon.';
        $old = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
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
        <div class="contact-card info-grid">
          <div>
            <div class="info-item d-flex align-items-center" data-aos="fade-up" data-aos-delay="200">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Address</h3>
                <p>University of Colombo School of Computing<br>Colombo 07, Sri Lanka</p>
              </div>
            </div>
          </div>
          <div>
            <div class="info-item d-flex align-items-center" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email Us</h3>
                <p><a href="mailto:support@mhpts.com">support@mhpts.com</a></p>
              </div>
            </div>
          </div>
          <div>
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
        <div class="contact-card">
        <?php if ($notice): ?><div class="alert alert-<?= e($noticeType) ?>" role="alert"><?= e($notice) ?></div><?php endif; ?>
        <form action="<?= WEB_URL ?>contact.php" method="POST" class="php-email-form">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 form-group">
              <label class="form-label" for="contact-name">Your name</label>
              <input id="contact-name" type="text" name="name" class="form-control" value="<?= e($old['name']) ?>" required>
            </div>
            <div class="col-md-6 form-group mt-3 mt-md-0">
              <label class="form-label" for="contact-email">Email address</label>
              <input id="contact-email" type="email" name="email" class="form-control" value="<?= e($old['email']) ?>" required>
            </div>
          </div>

          <div class="form-group mt-3">
            <label class="form-label" for="contact-subject">Subject</label>
            <input id="contact-subject" type="text" name="subject" class="form-control" value="<?= e($old['subject']) ?>" required>
          </div>

          <div class="form-group mt-3">
            <label class="form-label" for="contact-message">How can we help?</label>
            <textarea id="contact-message" name="message" class="form-control" rows="5" required><?= e($old['message']) ?></textarea>
          </div>

          <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary">Send Message</button>
          </div>
        </form>
        </div>
      </div>

    </div>
  </div>

</section><!-- End Contact Section -->

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>
