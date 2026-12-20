<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('user');

$userId = (int) $_SESSION['user_id'];
$statement = $conn->prepare('SELECT COUNT(*) AS total FROM blood_requests WHERE user_id = ?');
$statement->bind_param('i', $userId);
$statement->execute();
$totalRequests = (int) $statement->get_result()->fetch_assoc()['total'];

$page_title = 'User Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="content-card">
    <h2>Welcome, <?= h($_SESSION['name'] ?? 'User') ?></h2>
    <p>Manage your blood requests from here.</p>
    <h4 class="text-danger">Your requests: <?= $totalRequests ?></h4>
    <a class="btn btn-danger" href="../request.php">Request Blood</a>
    <a class="btn btn-outline-danger" href="../my-requests.php">My Requests</a>
    <a class="btn btn-outline-secondary" href="../search.php">Check Stock</a>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
