<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$error = '';
$bloodGroups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $bloodGroup = trim($_POST['blood_group'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $role = $_POST['role'] ?? 'user';
    $password = $_POST['password'] ?? '';

    if (!in_array($role, ['user', 'donor'], true)) {
        $role = 'user';
    }

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Enter a valid name and email, and a password of at least 8 characters.';
    } elseif (!in_array($bloodGroup, $bloodGroups, true)) {
        $error = 'Please select a valid blood group.';
    } elseif ($phone === '' || $address === '') {
        $error = 'Please complete all required fields.';
    } else {
        $check = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $check->bind_param('s', $email);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $error = 'This email is already registered.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $statement = $conn->prepare('INSERT INTO users (name, email, password, role, blood_group, address, contact, phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $statement->bind_param('ssssssss', $name, $email, $passwordHash, $role, $bloodGroup, $address, $phone, $phone);

            if ($statement->execute()) {
                flash('Registration successful. Please log in.', 'success');
                header('Location: login.php');
                exit;
            }

            $error = 'Registration failed. Please try again.';
        }
    }
}

$page_title = 'Register';
require_once __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="content-card">
            <h3 class="text-danger mb-3">Create Account</h3>
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger"><?= h($error) ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <div class="mb-3">
                    <label class="form-label" for="name">Full Name</label>
                    <input class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control" id="email" type="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="phone">Phone / Contact</label>
                    <input class="form-control" id="phone" name="phone" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="blood_group">Blood Group</label>
                    <select class="form-select" id="blood_group" name="blood_group" required>
                        <option value="">Select</option>
                        <?php foreach ($bloodGroups as $group): ?>
                            <option value="<?= h($group) ?>"><?= h($group) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="address">Address</label>
                    <textarea class="form-control" id="address" name="address" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="role">Account Type</label>
                    <select class="form-select" id="role" name="role">
                        <option value="user">User</option>
                        <option value="donor">Donor</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password (minimum 8 characters)</label>
                    <input class="form-control" id="password" type="password" name="password" minlength="8" autocomplete="new-password" required>
                </div>
                <button class="btn btn-danger w-100" type="submit">Register</button>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
