<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('donor');

$error = '';
$bloodGroups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $bloodGroup = $_POST['blood_group'] ?? '';
    $units = filter_var($_POST['units'] ?? null, FILTER_VALIDATE_INT);
    $location = trim($_POST['location'] ?? '');
    $donationDate = $_POST['donation_date'] ?? '';

    if (!in_array($bloodGroup, $bloodGroups, true) || $units === false || $units < 1 || $location === '' || $donationDate === '') {
        $error = 'Please complete all fields correctly.';
    } elseif ($donationDate > date('Y-m-d')) {
        $error = 'Donation date cannot be in the future.';
    } else {
        $userId = (int) $_SESSION['user_id'];
        $status = 'pending';
        $statement = $conn->prepare('INSERT INTO donations (user_id, blood_group, units, location, donation_date, status) VALUES (?, ?, ?, ?, ?, ?)');
        $statement->bind_param('isisss', $userId, $bloodGroup, $units, $location, $donationDate, $status);

        if ($statement->execute()) {
            flash('Donation submitted and is waiting for administrator approval.', 'success');
            header('Location: donation-history.php');
            exit;
        }

        $error = 'Could not submit donation. Please try again.';
    }
}

$page_title = 'Donate Blood';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="content-card">
            <h3 class="text-danger">Donate Blood</h3>
            <?php if ($error !== ''): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
            <form method="post" action="">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <div class="mb-3">
                    <label class="form-label" for="blood_group">Blood Group</label>
                    <select class="form-select" id="blood_group" name="blood_group" required>
                        <option value="">Select</option>
                        <?php foreach ($bloodGroups as $group): ?><option value="<?= h($group) ?>"><?= h($group) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3"><label class="form-label" for="units">Units</label><input class="form-control" id="units" type="number" min="1" name="units" required></div>
                <div class="mb-3"><label class="form-label" for="location">Donation Location</label><input class="form-control" id="location" name="location" required></div>
                <div class="mb-3"><label class="form-label" for="donation_date">Donation Date</label><input class="form-control" id="donation_date" type="date" name="donation_date" max="<?= date('Y-m-d') ?>" required></div>
                <button class="btn btn-danger" type="submit">Submit Donation</button>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
