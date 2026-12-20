<?php
session_start();
require_once __DIR__ . '/config/db.php';

$bloodStock = $conn->query("SELECT blood_group, units FROM blood_stock ORDER BY FIELD(blood_group, 'A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-')");
$page_title = 'Blood Availability';
require_once __DIR__ . '/includes/header.php';
?>
<div class="content-card">
    <h3 class="text-danger">Blood Availability</h3>
    <p class="text-muted">Current recorded blood stock.</p>
    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead class="table-danger"><tr><th>Blood Group</th><th>Available Units</th></tr></thead>
            <tbody>
                <?php while ($stock = $bloodStock->fetch_assoc()): ?>
                    <tr><td><?= htmlspecialchars($stock['blood_group'], ENT_QUOTES, 'UTF-8') ?></td><td><?= (int) $stock['units'] ?></td></tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
