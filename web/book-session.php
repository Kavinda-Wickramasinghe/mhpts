<?php
ob_start();
include __DIR__ . '/../init.php';

$conn = dbconnect();

$counselorId = isset($_GET['counselor_id']) ? (int)$_GET['counselor_id'] : 0;

$counselorsStmt = $conn->prepare(
    "SELECT c.id, c.title, c.specialization, c.qualifications, c.experience_years, c.status,
            u.first_name, u.last_name
     FROM counselors c
     JOIN users u ON u.id = c.user_id
     WHERE c.status = 'Active'
     ORDER BY c.id DESC"
);
$counselorsStmt->execute();
$counselors = $counselorsStmt->fetchAll(PDO::FETCH_ASSOC);

$servicesStmt = $conn->prepare("SELECT id, service_name, price, duration, description FROM services WHERE status = 'Active' ORDER BY id DESC");
$servicesStmt->execute();
$services = $servicesStmt->fetchAll(PDO::FETCH_ASSOC);

$scheduleStmt = $conn->prepare(
    "SELECT cs.id, cs.counselor_id, cs.schedule_date, cs.start_time, cs.end_time,
            c.title, u.first_name, u.last_name
     FROM counselor_schedules cs
     JOIN counselors c ON c.id = cs.counselor_id
     JOIN users u ON u.id = c.user_id
     WHERE cs.status = 'Available'
       AND cs.schedule_date >= CURDATE()
       AND (? = 0 OR cs.counselor_id = ?)
     ORDER BY cs.schedule_date ASC, cs.start_time ASC"
);
$scheduleStmt->execute([$counselorId, $counselorId]);
$schedules = $scheduleStmt->fetchAll(PDO::FETCH_ASSOC);

$selectedCounselor = null;
if ($counselorId > 0) {
    foreach ($counselors as $counselor) {
        if ((int)$counselor['id'] === $counselorId) {
            $selectedCounselor = $counselor;
            break;
        }
    }
}
?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card shadow-sm mb-4">
        <div class="card-body">
          <h2 class="mb-2">Book a Session</h2>
          <p class="text-muted mb-0">Select a counselor, service, and available schedule slot from the live database.</p>
        </div>
      </div>

      <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
          <strong>Choose Counselor</strong>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <?php foreach ($counselors as $counselor): ?>
              <div class="col-md-6 col-lg-4">
                <div class="border rounded p-3 h-100 <?= $counselorId === (int)$counselor['id'] ? 'border-primary' : '' ?>">
                  <h5 class="mb-1"><?= e(trim(($counselor['title'] ?? '') . ' ' . $counselor['first_name'] . ' ' . $counselor['last_name'])) ?></h5>
                  <p class="text-muted mb-2"><?= e($counselor['specialization'] ?? 'Counselor') ?></p>
                  <a href="<?= WEB_URL ?>book-session.php?counselor_id=<?= (int)$counselor['id'] ?>" class="btn btn-sm <?= $counselorId === (int)$counselor['id'] ? 'btn-primary' : 'btn-outline-primary' ?>">Select</a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
          <strong>Available Services</strong>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <?php foreach ($services as $service): ?>
              <div class="col-md-6 col-lg-3">
                <div class="border rounded p-3 h-100">
                  <h6 class="mb-1"><?= e($service['service_name']) ?></h6>
                  <p class="mb-1"><strong>Rs. <?= number_format((float)$service['price'], 2) ?></strong></p>
                  <p class="mb-1"><?= (int)$service['duration'] ?> minutes</p>
                  <small class="text-muted"><?= e($service['description'] ?? '') ?></small>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="card shadow-sm">
        <div class="card-header bg-white">
          <strong>Book From Available Slots</strong>
        </div>
        <div class="card-body">
          <?php if (empty($selectedCounselor)): ?>
            <div class="alert alert-info mb-0">Pick a counselor above to see their available dates and times.</div>
          <?php elseif (empty($schedules)): ?>
            <div class="alert alert-warning mb-0">No available schedule slots were found for this counselor.</div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Book</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($schedules as $schedule): ?>
                    <tr>
                      <td><?= e($schedule['schedule_date']) ?></td>
                      <td><?= e(substr($schedule['start_time'], 0, 5)) ?> - <?= e(substr($schedule['end_time'], 0, 5)) ?></td>
                      <td>
                        <form method="post" action="<?= WEB_URL ?>payments/booking.php" class="row g-2 align-items-end">
                          <input type="hidden" name="counselor_id" value="<?= (int)$schedule['counselor_id'] ?>">
                          <input type="hidden" name="schedule_id" value="<?= (int)$schedule['id'] ?>">
                          <input type="hidden" name="booking_date" value="<?= e($schedule['schedule_date']) ?>">
                          <input type="hidden" name="start_time" value="<?= e($schedule['start_time']) ?>">
                          <input type="hidden" name="end_time" value="<?= e($schedule['end_time']) ?>">
                          <div class="col-md-5">
                            <label class="form-label mb-1">Service</label>
                            <select name="service_id" class="form-select" required>
                              <option value="">Choose service</option>
                              <?php foreach ($services as $service): ?>
                                <option value="<?= (int)$service['id'] ?>">
                                  <?= e($service['service_name']) ?> - Rs. <?= number_format((float)$service['price'], 2) ?>
                                </option>
                              <?php endforeach; ?>
                            </select>
                          </div>
                          <div class="col-md-5">
                            <label class="form-label mb-1">Concern</label>
                            <input type="text" name="concern" class="form-control" placeholder="Optional note">
                          </div>
                          <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Book</button>
                          </div>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
