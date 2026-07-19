<?php
ob_start();
include __DIR__ . '/../../init.php';

$error = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title     = data_clean($_POST['title'] ?? '');
    $firstname = data_clean($_POST['firstname'] ?? '');
    $lastname  = data_clean($_POST['lastname'] ?? '');
    $email     = filter_var(data_clean($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $nic       = data_clean($_POST['nic'] ?? '');
    $mobile    = data_clean($_POST['mobile'] ?? '');
    $gender    = data_clean($_POST['gender'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirmpassword = $_POST['confirmpassword'] ?? '';

    $old = compact('title','firstname','lastname','email','nic','mobile','gender');

    if (empty($firstname)) $error['firstname'] = 'First name is required';
    if (empty($lastname)) $error['lastname'] = 'Last name is required';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $error['email'] = 'Valid email is required';
    if (empty($nic)) $error['nic'] = 'NIC is required';
    if (empty($mobile)) $error['mobile'] = 'Mobile number is required';
    if (empty($password) || strlen($password) < 8) $error['password'] = 'Password (min 8 chars)';
    if ($password !== $confirmpassword) $error['confirmpassword'] = 'Passwords do not match';

    // profile picture optional here
    $profile_picture = null;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png'])) {
            $dest = __DIR__ . '/../assets/img/uploads/';
            if (!is_dir($dest)) mkdir($dest, 0755, true);
            $fn = uniqid('coun_') . '.' . $ext;
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $dest . $fn)) {
                $profile_picture = $fn;
            }
        }
    }

    if (empty($error)) {
        try {
            $conn = dbconnect();
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, role_id, profile_picture) VALUES (?, ?, ?, ?, 2, ?)");
            $stmt->execute([$firstname, $lastname, $email, $hashed, $profile_picture]);
            $user_id = $conn->lastInsertId();

            $stmt = $conn->prepare("INSERT INTO counselors (user_id, title, gender, nic, mobile, status) VALUES (?, ?, ?, ?, ?, 'Active')");
            $stmt->execute([$user_id, $title, $gender, $nic, $mobile]);

            $_SESSION['flash'] = ['message' => 'Registration successful. Please login.', 'type' => 'success'];
            header('Location: register_success.php');
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error['general'] = 'Registration failed. Try again.';
        }
    }
}
?>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-4 p-lg-5">
                        <div class="row">
                            <div class="col-lg-5 d-none d-lg-block">
                                <h3 class="mb-3">Counselor Registration</h3>
                                <p class="text-muted">Join our network of professional counselors.</p>
                            </div>
                            <div class="col-lg-7">
                                <?php if (!empty($error['general'])): ?>
                                    <div class="alert alert-danger"><?= e($error['general']) ?></div>
                                <?php endif; ?>

                                <form method="post" enctype="multipart/form-data">
                                    <div class="row gy-3">
                                        <div class="col-md-4">
                                            <select name="title" class="form-control">
                                                <option value="">Title</option>
                                                <option value="Mr" <?= (isset($old['title']) && $old['title']=='Mr')?'selected':'' ?>>Mr</option>
                                                <option value="Mrs" <?= (isset($old['title']) && $old['title']=='Mrs')?'selected':'' ?>>Mrs</option>
                                                <option value="Dr" <?= (isset($old['title']) && $old['title']=='Dr')?'selected':'' ?>>Dr</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <input type="text" name="firstname" class="form-control" placeholder="First Name" value="<?= e($old['firstname'] ?? '') ?>">
                                        </div>

                                        <div class="col-md-4">
                                            <input type="text" name="lastname" class="form-control" placeholder="Last Name" value="<?= e($old['lastname'] ?? '') ?>">
                                        </div>

                                        <div class="col-md-6">
                                            <input type="email" name="email" class="form-control" placeholder="Email" value="<?= e($old['email'] ?? '') ?>">
                                        </div>

                                        <div class="col-md-6">
                                            <input type="text" name="nic" class="form-control" placeholder="NIC" value="<?= e($old['nic'] ?? '') ?>">
                                        </div>

                                        <div class="col-md-6">
                                            <input type="text" name="mobile" class="form-control" placeholder="Mobile" value="<?= e($old['mobile'] ?? '') ?>">
                                        </div>

                                        <div class="col-md-6">
                                            <select name="gender" class="form-control">
                                                <option value="">Gender</option>
                                                <option value="Male" <?= (isset($old['gender']) && $old['gender']=='Male')?'selected':'' ?>>Male</option>
                                                <option value="Female" <?= (isset($old['gender']) && $old['gender']=='Female')?'selected':'' ?>>Female</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <input type="password" name="password" class="form-control" placeholder="Password">
                                        </div>

                                        <div class="col-md-6">
                                            <input type="password" name="confirmpassword" class="form-control" placeholder="Confirm Password">
                                        </div>

                                        <div class="col-12">
                                            <label>Profile Picture (optional)</label>
                                            <input type="file" name="profile_picture" class="form-control">
                                        </div>

                                        <div class="col-12 text-center mt-3">
                                            <button type="submit" class="btn btn-primary btn-lg">Register as Counselor</button>
                                        </div>

                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>
