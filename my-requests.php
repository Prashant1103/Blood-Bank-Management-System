<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$statement = $conn->prepare('SELECT patient_name, blood_group, quantity, required_date, location, status FROM blood_requests WHERE user_id = ? ORDER BY id DESC');
$statement->bind_param('i', $userId);
$statement->execute();
$requests = $statement->get_result();

$page_title = 'My Blood Requests';
require_once __DIR__ . '/includes/header.php';
?>
<div class="content-card">
    <h3 class="text-danger">My Blood Requests</h3>
    <?php show_flash(); ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-danger"><tr><th>Patient</th><th>Blood</th><th>Units</th><th>Required Date</th><th>Location</th><th>Status</th></tr></thead>
            <tbody>
                <?php while ($request = $requests->fetch_assoc()): ?>
                    <tr>
                        <td><?= h($request['patient_name']) ?></td>
                        <td><?= h($request['blood_group']) ?></td>
                        <td><?= (int) $request['quantity'] ?></td>
                        <td><?= h($request['required_date']) ?></td>
                        <td><?= h($request['location']) ?></td>
                        <td><?= h(ucfirst($request['status'])) ?></td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($requests->num_rows === 0): ?><tr><td colspan="6" class="text-center">No requests yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
