<?php
$pageTitle = 'Beranda';
$activePage = 'index.php';
require __DIR__ . '/partials/header.php';
?>

<section class="hero">
    <div class="hero-copy">
        <p class="eyebrow">Portfolio Pribadi</p>
        <h1><?= e($profile['name']); ?></h1>
        <p class="role"><?= e($profile['title']); ?></p>
        <p class="lead"><?= e($profile['summary']); ?></p>
        <div class="hero-actions">
            <a class="button primary" href="kontak.php">Hubungi Saya</a>
            <a class="button secondary" href="pekerjaan.php">Lihat Pengalaman</a>
        </div>
    </div>
    <div class="hero-photo" aria-label="Foto profil">
        <?php if (file_exists($profile['image'])): ?>
            <img src="<?= e($profile['image']); ?>" alt="Foto <?= e($profile['name']); ?>">
        <?php else: ?>
            <div class="photo-placeholder">
                <span>DMM</span>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section two-column">
    <div>
        <p class="section-label">Biodata</p>
        <h2>Identitas Singkat</h2>
        <p class="section-copy"><?= e($profile['tagline']); ?></p>
    </div>
    <dl class="identity-list">
        <?php foreach ($identity as $label => $value): ?>
            <div>
                <dt><?= e($label); ?></dt>
                <dd><?= e($value); ?></dd>
            </div>
        <?php endforeach; ?>
    </dl>
</section>

<section class="section overview-section">
    <div class="section-heading">
        <p class="section-label">Ringkasan</p>
        <h2>Isi Website</h2>
    </div>
    <div class="overview-grid">
        <a class="overview-item" href="pendidikan.php">
            <span>Pendidikan</span>
            <strong><?= count($educations); ?> riwayat</strong>
        </a>
        <a class="overview-item" href="pekerjaan.php">
            <span>Pekerjaan</span>
            <strong><?= count($experiences); ?> pengalaman</strong>
        </a>
        <a class="overview-item" href="organisasi.php">
            <span>Organisasi</span>
            <strong><?= count($organizations); ?> aktivitas</strong>
        </a>
        <a class="overview-item" href="kontak.php">
            <span>Kontak</span>
            <strong>Email dan telepon</strong>
        </a>
    </div>
</section>

<section class="section skills-section">
    <div class="section-heading">
        <p class="section-label">Keahlian</p>
        <h2>Skill Teknis</h2>
    </div>
    <ul class="skill-list">
        <?php foreach ($skills as $skill): ?>
            <li><?= e($skill); ?></li>
        <?php endforeach; ?>
    </ul>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
