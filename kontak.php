<?php
$pageTitle = 'Kontak';
$activePage = 'kontak.php';
require __DIR__ . '/partials/header.php';
?>

<section class="page-hero">
    <p class="eyebrow">Kontak</p>
    <h1>Mari terhubung</h1>
    <p class="lead">Silakan hubungi saya melalui email atau nomor telepon untuk diskusi pekerjaan, project, atau kolaborasi pengembangan web.</p>
</section>

<section class="contact contact-page">
    <div>
        <p class="section-label">Domisili</p>
        <h2><?= e($profile['location']); ?></h2>
    </div>
    <div class="contact-links">
        <a href="mailto:<?= e($profile['email']); ?>"><?= e($profile['email']); ?></a>
        <a href="tel:<?= e(str_replace(' ', '', $profile['phone'])); ?>"><?= e($profile['phone']); ?></a>
        <a href="https://instagram.com/<?= e($profile['instagram']); ?>" target="_blank" rel="noopener">@<?= e($profile['instagram']); ?></a>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
