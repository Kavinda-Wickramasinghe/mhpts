<?php
/**
 * coun_register.php - Counselor Registration
 */

include '../init.php';

$error = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Extract and clean data
    $title       = data_clean($_POST['title'] ?? '');
    $firstname   = data_clean($_POST['firstname'] ?? '');
    $lastname    = data_clean($_POST['lastname'] ?? '');
    $address     = data_clean($_POST['address'] ?? '');
    $email       = data_clean($_POST['email'] ?? '');
    $nic         = data_clean($_POST['nic'] ?? '');
    $telephone   = data_clean($_POST['telephone'] ?? '');
    $mobile      = data_clean($_POST['mobile'] ?? '');
    $dob         = data_clean($_POST['dob'] ?? '');
    $gender      = data_clean($_POST['gender'] ?? '');
    $password    = $_POST['password'] ?? '';
    $confirmpassword = $_POST['confirmpassword'] ?? '';

    // Validation
    if (empty($title)) $error['title'] = "Title is required";
    if (empty($firstname)) $error['firstname'] = "First name is required";
    if (empty($lastname)) $error['lastname'] = "Last name is required";
    if (empty($address)) $error['address'] = "Address is required";
    if (empty($email)) $error['email'] = "Email is required";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error['email'] = "Invalid email format";
    if (empty($nic)) $error['nic'] = "NIC is required";
    if (empty($mobile)) $error['mobile'] = "Mobile number is required";
    if (empty($dob)) $error['dob'] = "Date of birth is required";
    if (empty($gender)) $error['gender'] = "Gender is required";

    if (empty($password)) {
        $error['password'] = "Password is required";
    } elseif (strlen($password) < 8) {
        $error['password'] = "Password must be at least 8 characters";
    }

    if (empty($confirmpassword)) {
        $error['confirmpassword'] = "Confirm password is required";
    } elseif ($password !== $confirmpassword) {
        $error['confirmpassword'] = "Passwords do not match";
    }

    // Profile Picture Upload
    $profile_picture = '';
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === 0) {
        $file = $_FILES['profile_picture'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (in_array($ext, $allowed)) {
            if ($file['size'] <= 2097152) { // 2MB
                $new_file_name = uniqid('coun_', true) . '.' . $ext;
                $destination = '../assets/img/uploads/' . $new_file_name;

                if (move_uploaded_file($file['tmp_name'], $destination)) {
                    $profile_picture = $new_file_name;
                } else {
                    $error['profile_picture'] = "Failed to upload profile picture.";
                }
            } else {
                $error['profile_picture'] = "File size must be less than 2MB.";
            }
        } else {
            $error['profile_picture'] = "Only JPG, JPEG & PNG files are allowed.";
        }
    } else {
        $error['profile_picture'] = "Profile picture is required.";
    }

    // Insert if no errors
    if (empty($error)) {
        try {
            $conn = dbconnect();
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert into users table
            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, role_id) VALUES (?, ?, ?, ?, 2)");
            $stmt->execute([$firstname, $lastname, $email, $hashed_password]);

            $user_id = $conn->lastInsertId();

            // Insert into counselors table
            $stmt = $conn->prepare("
                INSERT INTO counselors 
                (user_id, title, first_name, last_name, Address, email, nic, telephone, mobile, gender, password, profile_picture)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $user_id,
                $title,
                $firstname,
                $lastname,
                $address,
                $email,
                $nic,
                $telephone,
                $mobile,
                $gender,
                $hashed_password,
                $profile_picture
            ]);

            $_SESSION['flash'] = ['message' => 'Registration successful! Please login.', 'type' => 'success'];
            header("Location: register_success.php");
            exit;

        } catch (PDOException $e) {
            $error['general'] = "Registration failed. Please try again.";
        }
    }
}
?>

<section id="contact" class="contact section" style="margin-top: 100px;">
  <div class="container" data-aos="fade-up">
    <div class="row gy-4">

      <div class="col-lg-5">
        <div class="info-item">
          <i class="bi bi-person-plus"></i>
          <div>
            <h3>Counselor Registration</h3>
            <p>Join our network of professional mental health counselors.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <h2 class="mb-4">Register as a Counselor</h2>

        <?php if (!empty($error['general'])): ?>
          <div class="alert alert-danger"><?= $error['general'] ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="php-email-form">
          <div class="row gy-4">

            <div class="col-md-4">
              <select name="title" class="form-control">
                <option value="">Title</option>
                <option value="Mr" <?= $title=='Mr'?'selected':'' ?>>Mr</option>
                <option value="Mrs" <?= $title=='Mrs'?'selected':'' ?>>Mrs</option>
                <option value="Dr" <?= $title=='Dr'?'selected':'' ?>>Dr</option>
              </select>
              <span class="text-danger"><?= $error['title'] ?? '' ?></span>
            </div>

            <div class="col-md-4">
              <input type="text" name="firstname" class="form-control" placeholder="First Name" value="<?= e($firstname ?? '') ?>">
              <span class="text-danger"><?= $error['firstname'] ?? '' ?></span>
            </div>

            <div class="col-md-4">
              <input type="text" name="lastname" class="form-control" placeholder="Last Name" value="<?= e($lastname ?? '') ?>">
              <span class="text-danger"><?= $error['lastname'] ?? '' ?></span>
            </div>

            <div class="col-12">
              <textarea name="address" class="form-control" rows="3" placeholder="Address"><?= e($address ?? '') ?></textarea>
              <span class="text-danger"><?= $error['address'] ?? '' ?></span>
            </div>

            <div class="col-md-6">
              <input type="email" name="email" class="form-control" placeholder="Email" value="<?= e($email ?? '') ?>">
              <span class="text-danger"><?= $error['email'] ?? '' ?></span>
            </div>

            <div class="col-md-6">
              <input type="text" name="nic" class="form-control" placeholder="NIC Number" value="<?= e($nic ?? '') ?>">
              <span class="text-danger"><?= $error['nic'] ?? '' ?></span>
            </div>

            <div class="col-md-6">
              <input type="text" name="telephone" class="form-control" placeholder="Telephone" value="<?= e($telephone ?? '') ?>">
              <span class="text-danger"><?= $error['telephone'] ?? '' ?></span>
            </div>

            <div class="col-md-6">
              <input type="text" name="mobile" class="form-control" placeholder="Mobile Number" value="<?= e($mobile ?? '') ?>">
              <span class="text-danger"><?= $error['mobile'] ?? '' ?></span>
            </div>

            <div class="col-md-6">
              <input type="date" name="dob" class="form-control" value="<?= e($dob ?? '') ?>">
              <span class="text-danger"><?= $error['dob'] ?? '' ?></span>
            </div>

            <div class="col-md-6">
              <select name="gender" class="form-control">
                <option value="">Gender</option>
                <option value="Male" <?= $gender=='Male'?'selected':'' ?>>Male</option>
                <option value="Female" <?= $gender=='Female'?'selected':'' ?>>Female</option>
              </select>
              <span class="text-danger"><?= $error['gender'] ?? '' ?></span>
            </div>

            <div class="col-md-6">
              <input type="password" name="password" class="form-control" placeholder="Password">
              <span class="text-danger"><?= $error['password'] ?? '' ?></span>
            </div>

            <div class="col-md-6">
              <input type="password" name="confirmpassword" class="form-control" placeholder="Confirm Password">
              <span class="text-danger"><?= $error['confirmpassword'] ?? '' ?></span>
            </div>

            <div class="col-12">
              <label>Profile Picture</label>
              <input type="file" name="profile_picture" class="form-control">
              <span class="text-danger"><?= $error['profile_picture'] ?? '' ?></span>
            </div>

            <div class="col-12 text-center">
              <button type="submit" class="btn btn-primary btn-lg">Register as Counselor</button>
            </div>

          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php
$content = ob_get_clean();
include '../layout.php';
?>