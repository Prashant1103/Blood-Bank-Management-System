<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('admin');

$error = '';
$bloodGroups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $bloodGroup = $_POST['blood_group'] ?? '';
    $units = filter_var($_POST['units'] ?? null, FILTER_VALIDATE_INT);

    if (!in_array($bloodGroup, $bloodGroups, true) || $units === false || $units < 0) {
        $error = 'Invalid blood group or units.';
    } else {
        $statement = $conn->prepare('INSERT INTO blood_stock (blood_group, units) VALUES (?, ?) ON DUPLICATE KEY UPDATE units = VALUES(units)');
        $statement->bind_param('si', $bloodGroup, $units);
        $statement->execute();
        flash('Stock updated.', 'success');
        header('Location: stock.php');
        exit;
    }
}

$stockRows = $conn->query('SELECT blood_group, units FROM blood_stock ORDER BY blood_group');
$page_title = 'Manage Stock';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="content-card">
    <h3 class="text-danger">Manage Blood Stock</h3>
    <?php show_flash(); ?>
    <?php if ($error !== ''): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

    <form method="post" class="row g-2 mb-4" action="">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
        <div class="col-md-4">
            <label class="visually-hidden" for="blood_group">Blood Group</label>
            <select class="form-select" id="blood_group" name="blood_group" required>
                <?php foreach ($bloodGroups as $group): ?><option value="<?= h($group) ?>"><?= h($group) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4"><label class="visually-hidden" for="units">Available units</label><input class="form-control" id="units" type="number" min="0" name="units" placeholder="Set available units" required></div>
        <div class="col-md-4"><button class="btn btn-danger" type="submit">Save Stock</button></div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-danger"><tr><th>Blood Group</th><th>Units</th></tr></thead>
            <tbody>
                <?php while ($row = $stockRows->fetch_assoc()): ?>
                    <tr><td><?= h($row['blood_group']) ?></td><td><?= (int) $row['units'] ?></td></tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
