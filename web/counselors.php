<?php
ob_start();
include __DIR__ . '/../init.php';

$conn = dbconnect();
$stmt = $conn->prepare(
    "SELECT c.id, c.title, c.specialization, c.qualifications, c.experience_years, c.gender, c.mobile, c.status,
            u.first_name, u.last_name
     FROM counselors c
     JOIN users u ON u.id = c.user_id
     WHERE c.status = 'Active'
     ORDER BY c.id DESC"
);
$stmt->execute();
$counselors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="mb-1">Our Counselors</h2>
        <p class="text-muted mb-0">Meet the counselors available in the MHPTS database.</p>
      </div>
      <a href="<?= WEB_URL ?>book-session.php" class="btn btn-primary">Book a Session</a>
    </div>

    <div class="row g-4">
      <?php if (empty($counselors)): ?>
        <div class="col-12">
          <div class="alert alert-info mb-0">No active counselors are currently available.</div>
        </div>
      <?php endif; ?>

      <?php foreach ($counselors as $counselor): ?>
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <h5 class="card-title mb-1"><?= e(trim(($counselor['title'] ?? '') . ' ' . $counselor['first_name'] . ' ' . $counselor['last_name'])) ?></h5>
              <p class="text-muted mb-2"><?= e($counselor['specialization'] ?? 'Counselor') ?></p>
              <p class="mb-2"><strong>Experience:</strong> <?= (int)($counselor['experience_years'] ?? 0) ?> years</p>
              <p class="mb-2"><strong>Mobile:</strong> <?= e($counselor['mobile'] ?? '-') ?></p>
              <p class="mb-3"><strong>Status:</strong> <?= e($counselor['status'] ?? 'Active') ?></p>
              <a href="<?= WEB_URL ?>book-session.php?counselor_id=<?= (int)$counselor['id'] ?>" class="btn btn-outline-primary w-100">Book with this counselor</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>
