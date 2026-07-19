<?php
ob_start();
include __DIR__ . '/../../init.php';
?>

<section class="py-5 bg-light">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card shadow-lg border-0">

                    <div class="card-body text-center p-5">

                        <!-- Success Icon -->
                        <div class="mb-4">
                            <i class="bi bi-check-circle-fill text-success" style="font-size:80px;"></i>
                        </div>

                        <!-- Heading -->
                        <h2 class="text-success mb-3">
                            Registration Successful
                        </h2>

                        <!-- Message -->
                        <p class="lead">
                            Congratulations! Your account has been created successfully.
                        </p>

                        <p class="text-muted">
                            You can now log in to the Mental Health and Psychological Therapy
                            System (MHPTS) to book counselling sessions, manage appointments,
                            and access the services available to you.
                        </p>

                        <hr>

                        <!-- Information -->
                        <div class="row text-start mt-4">

                            <div class="col-md-4 mb-3">
                                <div class="border rounded p-3 h-100">

                                    <i class="bi bi-person-check-fill text-primary fs-3"></i>

                                    <h5 class="mt-3">
                                        Account Created
                                    </h5>

                                    <p class="text-muted mb-0">
                                        Your client account has been successfully registered.
                                    </p>

                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="border rounded p-3 h-100">

                                    <i class="bi bi-shield-check text-success fs-3"></i>

                                    <h5 class="mt-3">
                                        Secure Registration
                                    </h5>

                                    <p class="text-muted mb-0">
                                        Your personal information has been securely stored.
                                    </p>

                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="border rounded p-3 h-100">

                                    <i class="bi bi-calendar-check text-warning fs-3"></i>

                                    <h5 class="mt-3">
                                        Ready to Book
                                    </h5>

                                    <p class="text-muted mb-0">
                                        You can now log in and schedule your counselling sessions.
                                    </p>

                                </div>
                            </div>

                        </div>

                        <!-- Buttons -->
                        <div class="mt-5">

                            <a href="login.php" class="btn btn-success btn-lg me-2">
                                <i class="bi bi-box-arrow-in-right"></i>
                                Login Now
                            </a>

                            <a href="../../index.php" class="btn btn-outline-secondary btn-lg">
                                <i class="bi bi-house-door"></i>
                                Back to Home
                            </a>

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
