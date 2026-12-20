<?php
session_start();

$camps = [
    ['D P Bhosale College Koregaon', 'Koregaon, Rahimatpur Road — 415501'],
    ['Balaji Blood Centre', 'Sadar Bazar Road, Satara — 415501'],
    ['Yashwantrao Chavan Blood Bank Center', 'Shaniwar Peth, Karad — 415110'],
    ['Man Deshi Foundation', 'Dahiwadi College Ground — 416311'],
    ['Sevadip Foundation Pune', 'Saras Baug, Pune — 411030'],
];

$hospitals = [
    ['Civil Hospital Satara', 'Dr. Priyabrat Pani', '02162-238494'],
    ['Deenanath Mangeshkar Hospital and Research Center, Pune', '—', '02040151000'],
    ['A N Gujar Memorial Hospital and Blood Bank, Karad', '—', '(02164) 22868'],
];

$page_title = 'Camps & Hospitals';
require_once __DIR__ . '/includes/header.php';
?>
<h2 class="text-danger mb-4">Camps &amp; Hospitals</h2>
<h4>Blood Donation Camps / Centres</h4>
<div class="row g-3 mb-4">
    <?php foreach ($camps as $camp): ?>
        <div class="col-md-6"><div class="card shadow-sm p-3 h-100"><h5 class="text-danger"><?= htmlspecialchars($camp[0], ENT_QUOTES, 'UTF-8') ?></h5><p class="mb-0"><?= htmlspecialchars($camp[1], ENT_QUOTES, 'UTF-8') ?></p></div></div>
    <?php endforeach; ?>
</div>

<h4>Hospitals</h4>
<div class="row g-3">
    <?php foreach ($hospitals as $hospital): ?>
        <div class="col-md-6"><div class="card shadow-sm p-3 h-100"><h5 class="text-danger"><?= htmlspecialchars($hospital[0], ENT_QUOTES, 'UTF-8') ?></h5><p class="mb-1">Doctor: <?= htmlspecialchars($hospital[1], ENT_QUOTES, 'UTF-8') ?></p><p class="mb-0">Contact: <?= htmlspecialchars($hospital[2], ENT_QUOTES, 'UTF-8') ?></p></div></div>
    <?php endforeach; ?>
</div>
<div class="alert alert-info mt-4">Please call the hospital or blood centre to confirm current availability and operating details.</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
