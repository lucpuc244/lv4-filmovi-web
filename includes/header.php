<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($title ?? 'LUCIX VHS') ?></title>
    <link rel="icon" type="image/svg+xml" href="public/assets/favicon.svg">
    <link rel="alternate icon" href="public/assets/favicon.ico">
    <link rel="stylesheet" href="public/style.css">
    <link rel="stylesheet" href="lv4.css">
    <?php if (!empty($extra_css ?? [])): ?>
        <?php foreach ($extra_css as $css): ?>
            <link rel="stylesheet" href="<?= h($css) ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
<div id="vhsBoot" class="vhs-boot"><div class="boot-box"><div class="boot-line">C:\LUCIX&gt; BOOT VIDEO_ARCHIVE.EXE</div><div class="boot-title">LUCIX.EXE</div><div class="boot-sub">VIDEO DATABASE SYSTEM</div><div class="boot-progress"><span></span></div><div class="boot-line small">LOADING... ACCESS GRANTED</div></div></div>
<div id="vhsStatic" class="vhs-static"></div>
<header class="hero vhs-hero">
    <div class="auth-nav">
        <?php if (is_logged_in()): ?>
            <span class="auth-user">👤 <?= h($_SESSION['user']['username']) ?></span>
            <a href="logout.php">Odjava</a>
        <?php else: ?>
            <a href="login.php">Prijava</a>
            <a href="register.php">Registracija</a>
        <?php endif; ?>
    </div>
    <div class="wrapper">
        <div class="vhs-status">PLAY ▶ &nbsp; SP</div>
        <h1 class="glitch-title" data-text="LUCIX">LUCIX</h1>
        <div class="vhs-subtitle typing-text" data-type="VIDEO DATABASE SYSTEM">VIDEO DATABASE SYSTEM</div>
        <div class="vhs-date"><?= date('d. m. Y.') ?></div>
    </div>
</header>
<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
<nav class="main-nav wrapper">
    <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Početna</a>
    <a class="<?= $currentPage === 'grafikon.php' ? 'active' : '' ?>" href="grafikon.php">Grafikon</a>
    <a class="<?= $currentPage === 'galerija.php' ? 'active' : '' ?>" href="galerija.php">Galerija</a>
    <?php if (is_logged_in()): ?>
        <a class="<?= $currentPage === 'moja_videoteka.php' ? 'active' : '' ?>" href="moja_videoteka.php">Moja videoteka</a>
        <?php if (is_admin()): ?><a class="<?= $currentPage === 'admin_filmovi.php' ? 'active' : '' ?>" href="admin_filmovi.php">Admin</a><?php endif; ?>
    <?php endif; ?>
</nav>
<main class="wrapper">
