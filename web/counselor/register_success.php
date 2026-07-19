<?php
ob_start(); include __DIR__ . '/../../init.php'; $page_title='Registration Complete - MHPTS';
?>
<section class="py-5 bg-light"><div class="container"><div class="row justify-content-center"><div class="col-lg-6"><div class="card shadow-sm border-0 text-center"><div class="card-body p-5"><i class="bi bi-check-circle-fill text-success" style="font-size:4rem"></i><h2 class="mt-3">Registration successful</h2><p class="lead">Your counselor account is ready. Sign in to access your dashboard.</p><a href="<?=WEB_URL?>counselor/login.php" class="btn btn-primary btn-lg">Go to login</a></div></div></div></div></div></section>
<?php $content=ob_get_clean();include __DIR__.'/../layout.php'; ?>
