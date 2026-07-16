<?php
ob_start();
include '../../init.php';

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

                // Insert into users table
                $sql_user = "INSERT INTO users (email, password, user_role, role_id) 
                             VALUES (:email, :password, :user_role, :role_id)";

                $stmt_user = $conn->prepare($sql_user);
                $stmt_user->execute([
                    ':email'      => $email,
                    ':password'   => $hashed_password,
                    ':user_role'  => 'client',
                    ':role_id'    => 4
                ]);

                $userid = $conn->lastInsertId();

                // Insert into clients table (NO password duplication)
                $sql_client = "INSERT INTO clients 
                    (userid, title, first_name, last_name, address, district, nic, telephone, mobile, gender) 
                    VALUES 
                    (:userid, :title, :firstname, :lastname, :address, :district, :nic, :telephone, :mobile, :gender)";

                $stmt_client = $conn->prepare($sql_client);
                $stmt_client->execute([
                    ':userid'    => $userid,
                    ':title'     => $title,
                    ':firstname' => $firstname,
                    ':lastname'  => $lastname,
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

<section id="contact" class="contact section" style="margin-top: 100px;">
    <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">

            <!-- Left Info -->
            <div class="col-lg-5">
                <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                    <i class="bi bi-people flex-shrink-0"></i>
                    <div>
                        <h3>Client Registration</h3>
                        <p>Create your counselling account here.</p>
                    </div>
                </div>
                <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                    <i class="bi bi-shield-lock flex-shrink-0"></i>
                    <div>
                        <h3>Secure System</h3>
                        <p>Your personal details are securely stored.</p>
                    </div>
                </div>
            </div>

            <!-- Registration Form -->
            <div class="col-lg-7">
                <h1>Register As a Client</h1>

                <?php if (!empty($error['general'])): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error['general']) ?></div>
                <?php endif; ?>

                <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" class="php-email-form">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                    <div class="row gy-4">
                        <!-- Title -->
                        <div class="col-md-4">
                            <select name="title" class="form-control" required>
                                <option value="">-- Title --</option>
                                <option value="Mr" <?= $old['title']=='Mr' ? 'selected' : '' ?>>Mr</option>
                                <option value="Mrs" <?= $old['title']=='Mrs' ? 'selected' : '' ?>>Mrs</option>
                                <option value="Miss" <?= $old['title']=='Miss' ? 'selected' : '' ?>>Miss</option>
                                <option value="Dr" <?= $old['title']=='Dr' ? 'selected' : '' ?>>Dr</option>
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
                                <option value="Colombo" <?= $old['district']=='Colombo' ? 'selected' : '' ?>>Colombo</option>
                                <option value="Gampaha" <?= $old['district']=='Gampaha' ? 'selected' : '' ?>>Gampaha</option>
                                <option value="Kalutara" <?= $old['district']=='Kalutara' ? 'selected' : '' ?>>Kalutara</option>
                                <option value="Kandy" <?= $old['district']=='Kandy' ? 'selected' : '' ?>>Kandy</option>
                                <option value="Galle" <?= $old['district']=='Galle' ? 'selected' : '' ?>>Galle</option>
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
                                <option value="Male" <?= $old['gender']=='Male' ? 'selected' : '' ?>>Male</option>
                                <option value="Female" <?= $old['gender']=='Female' ? 'selected' : '' ?>>Female</option>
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
                        <div class="col-12 text-center">
                            <button type="submit">Register Now</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
include 'layout.php';
?>