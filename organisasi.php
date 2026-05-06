<?php
$pageTitle = 'Organisasi';
$activePage = 'organisasi.php';
require __DIR__ . '/partials/header.php';
?>

<section class="page-hero">
    <p class="eyebrow">Kolaborasi</p>
    <h1>Riwayat Organisasi</h1>
    <p class="lead">Aktivitas organisasi dan kolaborasi yang membentuk kemampuan komunikasi, kerja tim, dan pendampingan developer lain.</p>
</section>

<section class="section">
    <div class="organization-grid">
        <?php foreach ($organizations as $organization): ?>
            <article class="organization-item">
                <span class="period"><?= e($organization['period']); ?></span>
                <h3><?= e($organization['name']); ?></h3>
                <p class="company"><?= e($organization['role']); ?></p>
                <p><?= e($organization['description']); ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
