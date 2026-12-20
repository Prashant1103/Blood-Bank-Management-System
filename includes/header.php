<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPath = str_replace('\\', '/', $_SERVER['PHP_SELF'] ?? '');
$isNestedPage = preg_match('~/(admin|donor|user)/~', $currentPath) === 1;
$basePath = $isNestedPage ? '../' : '';
$isLoggedIn = !empty($_SESSION['user_id']);
$userRole = $_SESSION['role'] ?? '';
$pageTitle = $page_title ?? 'BMDS - Blood Bank Management System';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f6f8; }
        .navbar-brand { font-weight: 700; }
        .hero {
            background: linear-gradient(90deg, rgba(0, 0, 0, .72), rgba(0, 0, 0, .35)),
                url('https://images.unsplash.com/photo-1615461066841-6116e61058f4?auto=format&fit=crop&w=1600&q=80') center/cover;
            min-height: 390px;
            color: #fff;
            display: grid;
            place-items: center;
            text-align: center;
        }
        .card { border: 0; border-radius: 14px; }
        .content-card {
            background: #fff;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 3px 18px rgba(0, 0, 0, .07);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
    <div class="container">
        <a class="navbar-brand" href="<?= $basePath ?>index.php">🩸 BMDS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavigation">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>search.php">Blood Availability</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>camps-hospitals.php">Camps &amp; Hospitals</a></li>

                <?php if ($isLoggedIn): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>request.php">Request Blood</a></li>

                    <?php if ($userRole === 'user'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>user/dashboard.php">User Dashboard</a></li>
                    <?php elseif ($userRole === 'donor'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>donor/dashboard.php">Donor Dashboard</a></li>
                    <?php elseif ($userRole === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>admin/dashboard.php">Admin Dashboard</a></li>
                    <?php endif; ?>

                    <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>register.php">Register</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container py-4">
