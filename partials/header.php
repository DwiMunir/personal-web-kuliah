<?php
require_once __DIR__ . '/../data.php';

$pageTitle = $pageTitle ?? 'Portfolio';
$activePage = $activePage ?? basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle); ?> - <?= e($profile['name']); ?></title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <header class="site-header" id="site-header">
        <a class="brand" href="index.php">DMM</a>
        <button class="nav-toggle" id="nav-toggle" aria-label="Buka menu" aria-expanded="false" aria-controls="main-nav">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <nav class="nav" id="main-nav" aria-label="Navigasi utama">
            <?php foreach ($pages as $file => $label): ?>
                <a class="<?= $activePage === $file ? 'active' : ''; ?>" href="<?= e($file); ?>"><?= e($label); ?></a>
            <?php endforeach; ?>
        </nav>
    </header>
    <main>
    <script>
        (function () {
            var btn = document.getElementById('nav-toggle');
            var header = document.getElementById('site-header');
            btn.addEventListener('click', function () {
                var isOpen = header.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', isOpen);
                btn.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
            });
        })();
    </script>
