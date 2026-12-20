<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $requestId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
    $action = $_POST['action'] ?? '';
    $conn->begin_transaction();

    try {
        $lookup = $conn->prepare('SELECT blood_group, quantity, status FROM blood_requests WHERE id = ? FOR UPDATE');
        $lookup->bind_param('i', $requestId);
        $lookup->execute();
        $request = $lookup->get_result()->fetch_assoc();

        if (!$request || $request['status'] !== 'pending') {
            throw new RuntimeException('Request not found or already processed.');
        }

        if ($action === 'approve') {
            $stockLookup = $conn->prepare('SELECT units FROM blood_stock WHERE blood_group = ? FOR UPDATE');
            $stockLookup->bind_param('s', $request['blood_group']);
            $stockLookup->execute();
            $stock = $stockLookup->get_result()->fetch_assoc();

            if (!$stock || (int) $stock['units'] < (int) $request['quantity']) {
                throw new RuntimeException('Not enough stock to approve this request.');
            }

            $decreaseStock = $conn->prepare('UPDATE blood_stock SET units = units - ? WHERE blood_group = ?');
            $decreaseStock->bind_param('is', $request['quantity'], $request['blood_group']);
            $decreaseStock->execute();
            $newStatus = 'approved';
        } elseif ($action === 'reject') {
            $newStatus = 'rejected';
        } else {
            throw new RuntimeException('Invalid action.');
        }

        $update = $conn->prepare("UPDATE blood_requests SET status = ? WHERE id = ? AND status = 'pending'");
        $update->bind_param('si', $newStatus, $requestId);
        $update->execute();
        $conn->commit();
        flash('Blood request ' . $newStatus . '.', 'success');
    } catch (Throwable $exception) {
        $conn->rollback();
        flash($exception->getMessage(), 'danger');
    }

    header('Location: admin-requests.php');
    exit;
}

$requests = $conn->query('SELECT br.*, u.name FROM blood_requests br INNER JOIN users u ON u.id = br.user_id ORDER BY br.id DESC');
$page_title = 'Manage Blood Requests';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="content-card">
    <h3 class="text-danger">Manage Blood Requests</h3>
    <?php show_flash(); ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-danger"><tr><th>User</th><th>Patient</th><th>Blood</th><th>Units</th><th>Required</th><th>Location</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                <?php while ($request = $requests->fetch_assoc()): ?>
                    <tr>
                        <td><?= h($request['name']) ?></td>
                        <td><?= h($request['patient_name']) ?></td>
                        <td><?= h($request['blood_group']) ?></td>
                        <td><?= (int) $request['quantity'] ?></td>
                        <td><?= h($request['required_date']) ?></td>
                        <td><?= h($request['location']) ?></td>
                        <td><?= h(ucfirst($request['status'])) ?></td>
                        <td>
                            <?php if ($request['status'] === 'pending'): ?>
                                <form method="post" class="d-inline" action="">
                                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $request['id'] ?>">
                                    <button class="btn btn-success btn-sm" type="submit" name="action" value="approve">Approve</button>
                                </form>
                                <form method="post" class="d-inline" action="">
                                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $request['id'] ?>">
                                    <button class="btn btn-danger btn-sm" type="submit" name="action" value="reject">Reject</button>
                                </form>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($requests->num_rows === 0): ?><tr><td colspan="8" class="text-center">No requests found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
