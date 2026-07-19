<?php
ob_start();
include __DIR__ . '/../../init.php';

$error = [];
$old = []; // To preserve form values

// CSRF Token (add this in layout.php if not present)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error['general'] = "Security validation failed. Please try again.";
    } else {

        // Sanitize inputs
        $title       = data_clean($_POST['title'] ?? '');
        $firstname   = data_clean($_POST['firstname'] ?? '');
        $lastname    = data_clean($_POST['lastname'] ?? '');
        $address     = data_clean($_POST['address'] ?? '');
        $district    = data_clean($_POST['district'] ?? '');
        $email       = filter_var(data_clean($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $nic         = data_clean($_POST['nic'] ?? '');
        $telephone   = data_clean($_POST['telephone'] ?? '');
        $mobile      = data_clean($_POST['mobile'] ?? '');
        $gender      = data_clean($_POST['gender'] ?? '');
        $password    = $_POST['password'] ?? '';
        $confirmpassword = $_POST['confirmpassword'] ?? '';

        $old = [
            'title' => $title,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'address' => $address,
            'district' => $district,
            'email' => $email,
            'nic' => $nic,
            'telephone' => $telephone,
            'mobile' => $mobile,
            'gender' => $gender
        ];

        // ==================== VALIDATION ====================

        if (empty($title)) $error['title'] = "Title is required";
        if (empty($firstname)) $error['firstname'] = "First name is required";
        if (empty($lastname)) $error['lastname'] = "Last name is required";
        if (empty($address)) $error['address'] = "Address is required";
        if (empty($district)) $error['district'] = "District is required";
        if (empty($gender)) $error['gender'] = "Gender is required";

        if (empty($email)) {
            $error['email'] = "Email is required";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error['email'] = "Invalid email format";
        }

        if (empty($nic)) $error['nic'] = "NIC is required";
        if (empty($telephone)) $error['telephone'] = "Telephone number is required";
        if (empty($mobile)) $error['mobile'] = "Mobile number is required";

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

        // Check if email already exists
        if (empty($error) && !empty($email)) {
            $conn = dbconnect();
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            if ($stmt->rowCount() > 0) {
                $error['email'] = "Email address already registered";
            }
        }

        // ==================== INSERT DATA ====================
        if (empty($error)) {

            try {
                $conn = dbconnect();
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert into users table (matches mhpts_fixed.sql schema)
                $sql_user = "INSERT INTO users (first_name, last_name, email, password, role_id) 
                             VALUES (:firstname, :lastname, :email, :password, :role_id)";

                $stmt_user = $conn->prepare($sql_user);
                $stmt_user->execute([
                    ':firstname'  => $firstname,
                    ':lastname'   => $lastname,
                    ':email'      => $email,
                    ':password'   => $hashed_password,
                    ':role_id'    => 4
                ]);

                $user_id = $conn->lastInsertId();

                // Insert into clients table (user_id FK)
                $sql_client = "INSERT INTO clients 
                    (user_id, title, address, district, nic, telephone, mobile, gender) 
                    VALUES 
                    (:user_id, :title, :address, :district, :nic, :telephone, :mobile, :gender)";

                $stmt_client = $conn->prepare($sql_client);
                $stmt_client->execute([
                    ':user_id'   => $user_id,
                    ':title'     => $title,
                    ':address'   => $address,
                    ':district'  => $district,
                    ':nic'       => $nic,
                    ':telephone' => $telephone,
                    ':mobile'    => $mobile,
                    ':gender'    => $gender
                ]);

                // Success - redirect
                header('Location: register_success.php');
                exit();

            } catch (PDOException $e) {
                error_log("Registration Error: " . $e->getMessage());
                $error['general'] = "Registration failed. Please try again later.";
            }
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
                                <h3 class="mb-3">Client Registration</h3>
                                <p class="text-muted">Create your counselling account here. Your personal details are securely stored.</p>
                                <ul class="list-unstyled mt-4">
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Secure storage</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Ready to book sessions</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Progress tracking</li>
                                </ul>
                            </div>

                            <div class="col-lg-7">

                                <h2 class="mb-3 d-lg-none">Register As a Client</h2>

                                <?php if (!empty($error['general'])): ?>
                                    <div class="alert alert-danger"><?= htmlspecialchars($error['general']) ?></div>
                                <?php endif; ?>

                                <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" class="php-email-form">
                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                                    <div class="row gy-3">
                        <!-- Title -->
                        <div class="col-md-4">
                            <select name="title" class="form-control" required>
                                <option value="">-- Title --</option>
                                <option value="Mr" <?= (isset($old['title']) && $old['title']=='Mr') ? 'selected' : '' ?>>Mr</option>
                                <option value="Mrs" <?= (isset($old['title']) && $old['title']=='Mrs') ? 'selected' : '' ?>>Mrs</option>
                                <option value="Miss" <?= (isset($old['title']) && $old['title']=='Miss') ? 'selected' : '' ?>>Miss</option>
                                <option value="Dr" <?= (isset($old['title']) && $old['title']=='Dr') ? 'selected' : '' ?>>Dr</option>
                            </select>
                            <span style="color:red;"><?= $error['title'] ?? '' ?></span>
                        </div>

                        <!-- First Name -->
                        <div class="col-md-4">
                            <input type="text" name="firstname" class="form-control" placeholder="First Name" 
                                   value="<?= htmlspecialchars($old['firstname'] ?? '') ?>" required>
                            <span style="color:red;"><?= $error['firstname'] ?? '' ?></span>
                        </div>

                        <!-- Last Name -->
                        <div class="col-md-4">
                            <input type="text" name="lastname" class="form-control" placeholder="Last Name" 
                                   value="<?= htmlspecialchars($old['lastname'] ?? '') ?>" required>
                            <span style="color:red;"><?= $error['lastname'] ?? '' ?></span>
                        </div>

                        <!-- Address -->
                        <div class="col-md-12">
                            <textarea name="address" class="form-control" rows="3" placeholder="Address" required><?= htmlspecialchars($old['address'] ?? '') ?></textarea>
                            <span style="color:red;"><?= $error['address'] ?? '' ?></span>
                        </div>

                        <!-- District -->
                        <div class="col-md-6">
                            <select name="district" class="form-control" required>
                                <option value="">-- Select District --</option>
                                <option value="Colombo" <?= (isset($old['district']) && $old['district']=='Colombo') ? 'selected' : '' ?>>Colombo</option>
                                <option value="Gampaha" <?= (isset($old['district']) && $old['district']=='Gampaha') ? 'selected' : '' ?>>Gampaha</option>
                                <option value="Kalutara" <?= (isset($old['district']) && $old['district']=='Kalutara') ? 'selected' : '' ?>>Kalutara</option>
                                <option value="Kandy" <?= (isset($old['district']) && $old['district']=='Kandy') ? 'selected' : '' ?>>Kandy</option>
                                <option value="Galle" <?= (isset($old['district']) && $old['district']=='Galle') ? 'selected' : '' ?>>Galle</option>
                            </select>
                            <span style="color:red;"><?= $error['district'] ?? '' ?></span>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <input type="email" name="email" class="form-control" placeholder="Email Address" 
                                   value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
                            <span style="color:red;"><?= $error['email'] ?? '' ?></span>
                        </div>

                        <!-- NIC -->
                        <div class="col-md-6">
                            <input type="text" name="nic" class="form-control" placeholder="NIC Number" 
                                   value="<?= htmlspecialchars($old['nic'] ?? '') ?>" required>
                            <span style="color:red;"><?= $error['nic'] ?? '' ?></span>
                        </div>

                        <!-- Telephone -->
                        <div class="col-md-6">
                            <input type="text" name="telephone" class="form-control" placeholder="Telephone Number" 
                                   value="<?= htmlspecialchars($old['telephone'] ?? '') ?>" required>
                            <span style="color:red;"><?= $error['telephone'] ?? '' ?></span>
                        </div>

                        <!-- Mobile -->
                        <div class="col-md-6">
                            <input type="text" name="mobile" class="form-control" placeholder="Mobile Number" 
                                   value="<?= htmlspecialchars($old['mobile'] ?? '') ?>" required>
                            <span style="color:red;"><?= $error['mobile'] ?? '' ?></span>
                        </div>

                        <!-- Gender -->
                        <div class="col-md-6">
                            <select name="gender" class="form-control" required>
                                <option value="">-- Select Gender --</option>
                                <option value="Male" <?= (isset($old['gender']) && $old['gender']=='Male') ? 'selected' : '' ?>>Male</option>
                                <option value="Female" <?= (isset($old['gender']) && $old['gender']=='Female') ? 'selected' : '' ?>>Female</option>
                            </select>
                            <span style="color:red;"><?= $error['gender'] ?? '' ?></span>
                        </div>

                        <!-- Password -->
                        <div class="col-md-6">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                            <span style="color:red;"><?= $error['password'] ?? '' ?></span>
                        </div>

                        <!-- Confirm Password -->
                        <div class="col-md-6">
                            <input type="password" name="confirmpassword" class="form-control" placeholder="Confirm Password" required>
                            <span style="color:red;"><?= $error['confirmpassword'] ?? '' ?></span>
                        </div>

                                    <!-- Submit -->
                                    <div class="col-12 text-center mt-3">
                                        <button type="submit" class="btn btn-primary btn-lg">Register Now</button>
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
