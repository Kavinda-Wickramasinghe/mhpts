<?php
ob_start();
include __DIR__ . '/../../init.php';

$conn = dbConnect();
$error = [];

$firstname = '';
$email = '';
$phonenumber = '';
$emgcontactnumber = '';
$password = '';
$age_group = '';
$district = '';
$gender = '';
$method = '';
$category = '';
$concern = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form data
    $firstname = data_clean($_POST['firstname'] ?? '');
    $email = data_clean($_POST['email'] ?? '');
    $phonenumber = data_clean($_POST['phonenumber'] ?? '');
    $emgcontactnumber = data_clean($_POST['emgcontactnumber'] ?? '');
    $password = $_POST['password'] ?? '';
    $age_group = $_POST['age_group'] ?? '';
    $district = $_POST['district'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $method = $_POST['method'] ?? '';
    $category = $_POST['category'] ?? '';
    $concern = data_clean($_POST['concern'] ?? '');

    // First Name Validation
    if (empty($firstname)) {
        $error['firstname'] = "First Name is required.";
    }

    // Email Validation
    if (empty($email)) {
        $error['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error['email'] = "Enter a valid email address.";
    } else {

        $sql = "SELECT id FROM clients WHERE email = :email";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $error['email'] = "Email already exists.";
        }
    }

    // Phone Number Validation
    if (empty($phonenumber)) {
        $error['phonenumber'] = "Phone Number is required.";
    } elseif (!preg_match('/^[0-9]{10}$/', $phonenumber)) {
        $error['phonenumber'] = "Enter a valid 10-digit phone number.";
    }

    // Emergency Contact Validation
    if (empty($emgcontactnumber)) {
        $error['emgcontactnumber'] = "Emergency Contact Number is required.";
    } elseif (!preg_match('/^[0-9]{10}$/', $emgcontactnumber)) {
        $error['emgcontactnumber'] = "Enter a valid 10-digit emergency contact number.";
    }

    // Password Validation
    if (empty($password)) {
        $error['password'] = "Password is required.";
    } elseif (strlen($password) < 8) {
        $error['password'] = "Password must contain at least 8 characters.";
    }

    // Other Required Fields
    if (empty($age_group)) {
        $error['age_group'] = "Please select an age group.";
    }

    if (empty($district)) {
        $error['district'] = "Please select a district.";
    }

    if (empty($gender)) {
        $error['gender'] = "Please select a gender.";
    }

    if (empty($method)) {
        $error['method'] = "Please select a counselling method.";
    }

    if (empty($category)) {
        $error['category'] = "Please select a counselling category.";
    }

    if (empty($concern)) {
        $error['concern'] = "Please describe your concern.";
    }

    // Insert into Database
    if (empty($error)) {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {
                      $sql = "INSERT INTO clients
                    (firstname, email, phonenumber, emergence_contactnumber, password,
                     age_group, district, gender, method, category, concern)
                    VALUES
                    (:firstname, :email, :phonenumber, :emergence_contactnumber,
                     :password, :age_group, :district, :gender,
                     :method, :category, :concern)";

            $stmt = $conn->prepare($sql);

            $stmt->bindParam(':firstname', $firstname);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phonenumber', $phonenumber);
            $stmt->bindParam(':emergence_contactnumber', $emgcontactnumber);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':age_group', $age_group);
            $stmt->bindParam(':district', $district);
            $stmt->bindParam(':gender', $gender);
            $stmt->bindParam(':method', $method);
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':concern', $concern);

            $stmt->execute();

            header("Location: regis_success.php");
            exit();

        } catch (PDOException $e) {
            die("Database Error: " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MHPTS - Client Registration</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Client Registration</h3>
                </div>

                <div class="card-body">

                    <form method="POST">

                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text"
                                   name="firstname"
                                   class="form-control"
                                   value="<?= htmlspecialchars($firstname) ?>">

                            <small class="text-danger">
                                <?= $error['firstname'] ?? '' ?>
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="<?= htmlspecialchars($email) ?>">

                            <small class="text-danger">
                                <?= $error['email'] ?? '' ?>
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Phone Number</label>

                            <input type="tel"
                                   name="phonenumber"
                                   class="form-control"
                                   value="<?= htmlspecialchars($phonenumber) ?>">

                            <small class="text-danger">
                                <?= $error['phonenumber'] ?? '' ?>
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Emergency Contact Number</label>

                            <input type="tel"
                                   name="emgcontactnumber"
                                   class="form-control"
                                   value="<?= htmlspecialchars($emgcontactnumber) ?>">

                            <small class="text-danger">
                                <?= $error['emgcontactnumber'] ?? '' ?>
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Password</label>

                            <input type="password"
                                   name="password"
                                   class="form-control">

                            <small class="text-danger">
                                <?= $error['password'] ?? '' ?>
                            </small>
                        </div>

                        <!-- Age Group -->
                        <div class="form-group">

                            <label>Age Group</label>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="age_group"
                                       value="5-12"
                                       <?= ($age_group == '5-12') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    5 - 12 Years
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="age_group"
                                       value="13-17"
                                       <?= ($age_group == '13-17') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    13 - 17 Years
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="age_group"
                                       value="18-25"
                                       <?= ($age_group == '18-25') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    18 - 25 Years
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="age_group"
                                       value="26-59"
                                       <?= ($age_group == '26-59') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    26 - 59 Years
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="age_group"
                                       value="60+"
                                       <?= ($age_group == '60+') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    Above 60 Years
                                </label>
                            </div>

                            <small class="text-danger">
                                <?= $error['age_group'] ?? '' ?>
                            </small>

                        </div>

                        <!-- District -->
                        <div class="form-group">

                            <label>Select District</label>

                            <select name="district" class="form-control">

                                <option value="">-- Select District --</option>

                                <option value="Colombo"
                                    <?= ($district == 'Colombo') ? 'selected' : '' ?>>
                                    Colombo
                                </option>

                                <option value="Kalutara"
                                    <?= ($district == 'Kalutara') ? 'selected' : '' ?>>
                                    Kalutara
                                </option>

                                <option value="Matara"
                                    <?= ($district == 'Matara') ? 'selected' : '' ?>>
                                    Matara
                                </option>

                            </select>

                            <small class="text-danger">
                                <?= $error['district'] ?? '' ?>
                            </small>

                        </div>

                        <!-- Gender -->
                        <div class="form-group">

                            <label>Gender</label>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="gender"
                                       value="Male"
                                       <?= ($gender == 'Male') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    Male
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="gender"
                                       value="Female"
                                       <?= ($gender == 'Female') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    Female
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="gender"
                                       value="Other"
                                       <?= ($gender == 'Other') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    Other
                                </label>
                            </div>

                            <small class="text-danger">
                                <?= $error['gender'] ?? '' ?>
                            </small>

                        </div>

                        <!-- Preferred Counselling Method -->
                        <div class="form-group">

                            <label>Preferred Counselling Method</label>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="method"
                                       value="Online"
                                       <?= ($method == 'Online') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    Online
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="method"
                                       value="Physical"
                                       <?= ($method == 'Physical') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    Physical
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="method"
                                       value="Phone Call"
                                       <?= ($method == 'Phone Call') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    Phone Call
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="method"
                                       value="Chat"
                                       <?= ($method == 'Chat') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    Chat
                                </label>
                            </div>

                            <small class="text-danger">
                                <?= $error['method'] ?? '' ?>
                            </small>

                        </div>
                        <!-- Counselling Category -->
                        <div class="form-group">

                            <label>Counselling Category</label>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="category"
                                       value="Individual"
                                       <?= ($category == 'Individual') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    Individual
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="category"
                                       value="Group"
                                       <?= ($category == 'Group') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    Group
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="category"
                                       value="Family Counselling"
                                       <?= ($category == 'Family Counselling') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    Family Counselling
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="category"
                                       value="Couples Therapy"
                                       <?= ($category == 'Couples Therapy') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    Couples Therapy
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="category"
                                       value="Crisis Support"
                                       <?= ($category == 'Crisis Support') ? 'checked' : '' ?>>

                                <label class="form-check-label">
                                    Crisis Support
                                </label>
                            </div>

                            <small class="text-danger">
                                <?= $error['category'] ?? '' ?>
                            </small>

                        </div>

                        <!-- Mental Health Concern -->
                        <div class="form-group">

                            <label>Describe Your Concern</label>

                            <textarea
                                name="concern"
                                class="form-control"
                                rows="5"><?= htmlspecialchars($concern) ?></textarea>

                            <small class="text-danger">
                                <?= $error['concern'] ?? '' ?>
                            </small>

                        </div>

                        <!-- Buttons -->
                        <div class="text-center mt-4">

                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                Register
                            </button>

                            <a href="../login.php" class="btn btn-secondary btn-lg px-5">
                                Cancel
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>

</body>

</html>

<?php
$content = ob_get_clean();

// If this page is part of your dashboard, uncomment the line below
// include '../layout-dashboard.php';
?>
