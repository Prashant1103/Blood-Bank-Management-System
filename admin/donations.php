<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $donationId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
    $action = $_POST['action'] ?? '';
    $conn->begin_transaction();

    try {
        $lookup = $conn->prepare('SELECT blood_group, units, status FROM donations WHERE id = ? FOR UPDATE');
        $lookup->bind_param('i', $donationId);
        $lookup->execute();
        $donation = $lookup->get_result()->fetch_assoc();

        if (!$donation || $donation['status'] !== 'pending') {
            throw new RuntimeException('Donation not found or already processed.');
        }

        if ($action === 'approve') {
            $stockUpdate = $conn->prepare('INSERT INTO blood_stock (blood_group, units) VALUES (?, ?) ON DUPLICATE KEY UPDATE units = units + VALUES(units)');
            $stockUpdate->bind_param('si', $donation['blood_group'], $donation['units']);
            $stockUpdate->execute();
            $newStatus = 'approved';
        } elseif ($action === 'reject') {
            $newStatus = 'rejected';
        } else {
            throw new RuntimeException('Invalid action.');
        }

        $update = $conn->prepare("UPDATE donations SET status = ? WHERE id = ? AND status = 'pending'");
        $update->bind_param('si', $newStatus, $donationId);
        $update->execute();
        $conn->commit();
        flash('Donation ' . $newStatus . ' successfully.', 'success');
    } catch (Throwable $exception) {
        $conn->rollback();
        flash($exception->getMessage(), 'danger');
    }

    header('Location: donations.php');
    exit;
}

$donations = $conn->query('SELECT d.*, u.name FROM donations d INNER JOIN users u ON u.id = d.user_id ORDER BY d.id DESC');
$page_title = 'Manage Donations';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="content-card">
    <h3 class="text-danger">Donation Approval</h3>
    <?php show_flash(); ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-danger"><tr><th>Donor</th><th>Blood</th><th>Units</th><th>Location</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                <?php while ($donation = $donations->fetch_assoc()): ?>
                    <tr>
                        <td><?= h($donation['name']) ?></td>
                        <td><?= h($donation['blood_group']) ?></td>
                        <td><?= (int) $donation['units'] ?></td>
                        <td><?= h($donation['location']) ?></td>
                        <td><?= h($donation['donation_date']) ?></td>
                        <td><?= h(ucfirst($donation['status'])) ?></td>
                        <td>
                            <?php if ($donation['status'] === 'pending'): ?>
                                <form method="post" class="d-inline" action="">
                                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $donation['id'] ?>">
                                    <button class="btn btn-success btn-sm" type="submit" name="action" value="approve">Approve</button>
                                </form>
                                <form method="post" class="d-inline" action="">
                                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $donation['id'] ?>">
                                    <button class="btn btn-danger btn-sm" type="submit" name="action" value="reject">Reject</button>
                                </form>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($donations->num_rows === 0): ?><tr><td colspan="7" class="text-center">No donations found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
