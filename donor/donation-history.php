<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('donor');

$userId = (int) $_SESSION['user_id'];
$statement = $conn->prepare('SELECT blood_group, units, location, donation_date, status FROM donations WHERE user_id = ? ORDER BY donation_date DESC, id DESC');
$statement->bind_param('i', $userId);
$statement->execute();
$donations = $statement->get_result();

$page_title = 'Donation History';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="content-card">
    <h3 class="text-danger">My Donation History</h3>
    <?php show_flash(); ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-danger"><tr><th>Blood</th><th>Units</th><th>Location</th><th>Date</th><th>Status</th></tr></thead>
            <tbody>
                <?php while ($donation = $donations->fetch_assoc()): ?>
                    <tr>
                        <td><?= h($donation['blood_group']) ?></td>
                        <td><?= (int) $donation['units'] ?></td>
                        <td><?= h($donation['location']) ?></td>
                        <td><?= h($donation['donation_date']) ?></td>
                        <td><?= h(ucfirst($donation['status'])) ?></td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($donations->num_rows === 0): ?><tr><td colspan="5" class="text-center">No donations submitted yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
