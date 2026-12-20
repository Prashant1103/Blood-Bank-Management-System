<?php
session_start();
$page_title = 'BMDS - Blood Bank Management System';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero rounded-3 mb-5">
    <div class="p-4">
        <h1 class="display-4 fw-bold">Blood Bank &amp; Donor Management System</h1>
        <p class="lead">Donate Blood, Save Lives.</p>
        <a class="btn btn-danger btn-lg" href="register.php">Become a Donor</a>
    </div>
</section>

<div class="row g-4 text-center">
    <div class="col-md-4">
        <div class="card shadow-sm p-4 h-100">
            <h3 class="text-danger">Donate Blood</h3>
            <p>Register as a donor and submit your donation for administrator approval.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm p-4 h-100">
            <h3 class="text-danger">Request Blood</h3>
            <p>Check recorded stock availability and submit a blood request.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm p-4 h-100">
            <h3 class="text-danger">Find Camps &amp; Hospitals</h3>
            <p>View the listed blood donation camps and hospitals.</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
