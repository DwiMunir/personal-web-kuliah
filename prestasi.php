<?php
$pageTitle = 'Prestasi';
$activePage = 'prestasi.php';
require __DIR__ . '/partials/header.php';
?>

<section class="page-hero">
    <p class="eyebrow">Penghargaan</p>
    <h1>Prestasi</h1>
    <p class="lead">Pencapaian dalam kompetisi dan lomba yang pernah diikuti di bidang pemrograman dan teknologi.</p>
</section>

<section class="section">
    <div class="achievement-list">
        <?php foreach ($achievements as $a): ?>
        <div class="achievement-item">
            <div class="achievement-rank">
                <span><?= e($a['rank']); ?></span>
            </div>
            <div class="achievement-body">
                <p class="period"><?= e($a['year']); ?> &middot; <?= e($a['organizer']); ?></p>
                <h3><?= e($a['competition']); ?></h3>
                <p class="company"><?= e($a['category']); ?></p>
                <p><?= e($a['description']); ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
