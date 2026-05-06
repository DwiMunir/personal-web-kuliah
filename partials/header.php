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
    <header class="site-header">
        <a class="brand" href="index.php">DMM</a>
        <nav class="nav" aria-label="Navigasi utama">
            <?php foreach ($pages as $file => $label): ?>
                <a class="<?= $activePage === $file ? 'active' : ''; ?>" href="<?= e($file); ?>"><?= e($label); ?></a>
            <?php endforeach; ?>
        </nav>
    </header>
    <main>
