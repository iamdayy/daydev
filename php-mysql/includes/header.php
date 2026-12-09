<?php
$pageTitle = $pageTitle ?? 'Daydev Studio';
$currentPage = $currentPage ?? '';
$siteName = setting('site_name', 'Daydev Studio');
?>
<!doctype html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Daydev Studio — dari ide menjadi aplikasi.">
  <title><?= e($pageTitle) ?> — <?= e($siteName) ?></title>
  <link rel="stylesheet" href="assets/site.css">
  <script src="assets/site.js" defer></script>
</head>
<body>
<a class="skip-link" href="#main">Lewati ke konten</a>
<header class="site-header">
  <div class="nav-wrap">
    <a class="brand" href="index.php" aria-label="<?= e($siteName) ?>, beranda"><span class="brand-mark">d</span><span>daydev<span class="brand-dot">.</span></span></a>
    <nav class="desktop-nav" aria-label="Navigasi utama">
      <a class="nav-link <?= $currentPage === 'home' ? 'active' : '' ?>" href="index.php">Beranda</a>
      <a class="nav-link <?= $currentPage === 'about' ? 'active' : '' ?>" href="about.php">Tentang</a>
      <a class="nav-link" href="index.php#capabilities">Layanan</a>
      <a class="nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>" href="contact.php">Kontak</a>
    </nav>
    <div class="nav-actions">
      <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="Ganti tema" title="Ganti tema"><span aria-hidden="true" data-theme-icon>☾</span></button>
      <a class="button button-small nav-cta" href="contact.php">Konsultasi gratis</a>
      <details class="mobile-menu">
        <summary aria-label="Buka menu"><span class="menu-lines" aria-hidden="true"></span></summary>
        <nav class="mobile-panel" aria-label="Navigasi mobile">
          <a href="index.php">Beranda</a><a href="about.php">Tentang</a><a href="index.php#capabilities">Layanan</a><a href="contact.php">Kontak</a>
        </nav>
      </details>
    </div>
  </div>
</header>
