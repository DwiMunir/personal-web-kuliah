<?php
$pageTitle = 'Pendidikan';
$activePage = 'pendidikan.php';
require __DIR__ . '/partials/header.php';
?>

<section class="page-hero">
    <p class="eyebrow">Riwayat</p>
    <h1>Pendidikan</h1>
    <p class="lead">Daftar pendidikan formal dan pelatihan yang mendukung kemampuan saya dalam bidang informatika dan pengembangan web.</p>
</section>

<section class="section">
    <div class="timeline detail-timeline">
        <?php foreach ($educations as $education): ?>
            <article class="timeline-item">
                <span class="period"><?= e($education['year']); ?></span>
                <h3><?= e($education['school']); ?></h3>
                <p class="company"><?= e($education['major']); ?></p>
                <p><?= e($education['focus']); ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
