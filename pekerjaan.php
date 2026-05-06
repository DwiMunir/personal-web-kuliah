<?php
$pageTitle = 'Pekerjaan';
$activePage = 'pekerjaan.php';
require __DIR__ . '/partials/header.php';
?>

<section class="page-hero">
    <p class="eyebrow">Karier</p>
    <h1>Riwayat Pekerjaan</h1>
    <p class="lead">Pengalaman kerja yang berhubungan dengan frontend, backend, CRM, otomasi, dan aplikasi web untuk kebutuhan bisnis.</p>
</section>

<section class="section">
    <div class="work-list">
        <?php foreach ($experiences as $experience): ?>
            <article class="work-item">
                <div>
                    <span class="period"><?= e($experience['period']); ?></span>
                    <h3><?= e($experience['role']); ?></h3>
                    <p class="company"><?= e($experience['company']); ?></p>
                </div>
                <p><?= e($experience['description']); ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
