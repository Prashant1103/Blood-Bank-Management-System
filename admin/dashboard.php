<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('admin');

$userCount = (int) $conn->query('SELECT COUNT(*) AS total FROM users')->fetch_assoc()['total'];
$pendingRequests = (int) $conn->query("SELECT COUNT(*) AS total FROM blood_requests WHERE status = 'pending'")->fetch_assoc()['total'];
$pendingDonations = (int) $conn->query("SELECT COUNT(*) AS total FROM donations WHERE status = 'pending'")->fetch_assoc()['total'];

$page_title = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="content-card">
    <h2 class="text-danger">Admin Dashboard</h2>
    <div class="row g-3 my-3">
        <div class="col-md-4"><div class="card bg-light p-3"><h6>Registered Accounts</h6><h2><?= $userCount ?></h2></div></div>
        <div class="col-md-4"><div class="card bg-light p-3"><h6>Pending Blood Requests</h6><h2><?= $pendingRequests ?></h2></div></div>
        <div class="col-md-4"><div class="card bg-light p-3"><h6>Pending Donations</h6><h2><?= $pendingDonations ?></h2></div></div>
    </div>
    <a class="btn btn-danger mb-2" href="donations.php">Manage Donations</a>
    <a class="btn btn-danger mb-2" href="admin-requests.php">Manage Blood Requests</a>
    <a class="btn btn-outline-danger mb-2" href="stock.php">Manage Blood Stock</a>
    <a class="btn btn-outline-secondary mb-2" href="../search.php">View Stock</a>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
