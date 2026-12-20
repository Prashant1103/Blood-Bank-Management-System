<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('donor');

$userId = (int) $_SESSION['user_id'];
$statsStatement = $conn->prepare("SELECT COUNT(*) AS total, COALESCE(SUM(units), 0) AS units FROM donations WHERE user_id = ? AND status = 'approved'");
$statsStatement->bind_param('i', $userId);
$statsStatement->execute();
$stats = $statsStatement->get_result()->fetch_assoc();

$lastStatement = $conn->prepare("SELECT donation_date FROM donations WHERE user_id = ? AND status = 'approved' ORDER BY donation_date DESC LIMIT 1");
$lastStatement->bind_param('i', $userId);
$lastStatement->execute();
$lastDonation = $lastStatement->get_result()->fetch_assoc();

$page_title = 'Donor Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="content-card">
    <h2>Welcome, <?= h($_SESSION['name'] ?? 'Donor') ?></h2>
    <p>Thank you for helping save lives.</p>

    <div class="row g-3 my-2">
        <div class="col-md-4"><div class="card bg-light p-3"><h6>Approved Donations</h6><h2 class="text-danger"><?= (int) $stats['total'] ?></h2></div></div>
        <div class="col-md-4"><div class="card bg-light p-3"><h6>Total Units Donated</h6><h2 class="text-danger"><?= (int) $stats['units'] ?></h2></div></div>
        <div class="col-md-4"><div class="card bg-light p-3"><h6>Last Donation</h6><h5 class="text-danger"><?= $lastDonation ? h($lastDonation['donation_date']) : '—' ?></h5></div></div>
    </div>

    <a class="btn btn-danger" href="donate.php">Donate Blood</a>
    <a class="btn btn-outline-danger" href="donation-history.php">Donation History</a>
    <a class="btn btn-outline-secondary" href="../request.php">Request Blood</a>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
