<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$bloodGroups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
$locations = [
    'D P Bhosale College Koregaon — Koregaon, Rahimatpur Road, 415501',
    'Balaji Blood Centre — Sadar Bazar Road, Satara, 415501',
    'Yashwantrao Chavan Blood Bank Center — Shaniwar Peth, Karad, 415110',
    'Man Deshi Foundation — Dahiwadi College Ground, 416311',
    'Sevadip Foundation Pune — Saras Baug, Pune, 411030',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $patientName = trim($_POST['patient_name'] ?? '');
    $bloodGroup = $_POST['blood_group'] ?? '';
    $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
    $requiredDate = $_POST['required_date'] ?? '';
    $contact = trim($_POST['contact'] ?? '');
    $reason = trim($_POST['reason'] ?? '');
    $location = $_POST['location'] ?? '';

    if (!in_array($location, $locations, true)) {
        $error = 'Please select one valid camp/location.';
    } elseif ($patientName === '' || !in_array($bloodGroup, $bloodGroups, true) || $quantity === false || $quantity < 1) {
        $error = 'Please enter a valid patient name, blood group and quantity.';
    } elseif ($requiredDate === '' || $requiredDate < date('Y-m-d') || $contact === '' || $reason === '') {
        $error = 'Please complete all request details with a valid required date.';
    } else {
        $stockCheck = $conn->prepare('SELECT units FROM blood_stock WHERE blood_group = ?');
        $stockCheck->bind_param('s', $bloodGroup);
        $stockCheck->execute();
        $stock = $stockCheck->get_result()->fetch_assoc();

        if (!$stock || (int) $stock['units'] < $quantity) {
            $error = 'Blood stock is not currently available in the requested quantity. Please contact the selected hospital/camp for urgent assistance.';
        } else {
            $userId = (int) $_SESSION['user_id'];
            $statement = $conn->prepare("INSERT INTO blood_requests (user_id, patient_name, blood_group, quantity, required_date, contact, reason, location, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
            $statement->bind_param('ississss', $userId, $patientName, $bloodGroup, $quantity, $requiredDate, $contact, $reason, $location);

            if ($statement->execute()) {
                flash('Blood request submitted successfully. It is waiting for administrator review.', 'success');
                header('Location: my-requests.php');
                exit;
            }

            $error = 'Could not submit request. Please try again.';
        }
    }
}

$page_title = 'Request Blood';
require_once __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="content-card">
            <h3 class="text-danger">Request Blood</h3>
            <?php if ($error !== ''): ?><div class="alert alert-warning"><?= h($error) ?></div><?php endif; ?>

            <form method="post" action="">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <div class="mb-3"><label class="form-label" for="patient_name">Patient Name</label><input class="form-control" id="patient_name" name="patient_name" required></div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label" for="blood_group">Blood Group</label><select class="form-select" id="blood_group" name="blood_group" required><option value="">Select</option><?php foreach ($bloodGroups as $group): ?><option value="<?= h($group) ?>"><?= h($group) ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-6 mb-3"><label class="form-label" for="quantity">Quantity (units)</label><input class="form-control" id="quantity" type="number" min="1" name="quantity" required></div>
                </div>
                <div class="mb-3"><label class="form-label" for="required_date">Required Date</label><input class="form-control" id="required_date" type="date" name="required_date" min="<?= date('Y-m-d') ?>" required></div>
                <div class="mb-3"><label class="form-label" for="contact">Contact Number</label><input class="form-control" id="contact" name="contact" required></div>
                <div class="mb-3"><label class="form-label" for="reason">Reason</label><textarea class="form-control" id="reason" name="reason" required></textarea></div>
                <fieldset class="mb-3">
                    <legend class="fs-6 fw-bold">Select one camp / blood centre (one location only)</legend>
                    <?php foreach ($locations as $index => $locationName): ?>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="location" id="location<?= $index ?>" value="<?= h($locationName) ?>" required>
                            <label class="form-check-label" for="location<?= $index ?>"><?= h($locationName) ?></label>
                        </div>
                    <?php endforeach; ?>
                </fieldset>
                <button class="btn btn-danger w-100" type="submit">Submit Request</button>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
