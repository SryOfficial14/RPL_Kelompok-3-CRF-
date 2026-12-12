<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? e($pageTitle) . ' — ' : '' ?>CRF SIFIN v1.3.0</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="topbar">
    <div class="container topbar-inner">
      <div class="brand">
        <div class="brand-badge">SIFIN</div>
        <div>
          <div class="brand-title">Change Request Management (CRF)</div>
          <div class="brand-sub">Sistem Informasi Inventaris v1.3.0 &bull; Kelompok 3 D3 MI PNP Pelalawan</div>
        </div>
      </div>
      <nav class="nav">
        <a href="index.php" class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>">Daftar CRF</a>
        <a href="form.php" class="nav-link <?= $currentPage === 'form.php' ? 'active' : '' ?>">+ Ajukan CRF</a>
        <a href="maintenance.php" class="nav-link <?= $currentPage === 'maintenance.php' ? 'active' : '' ?>">Maintenance Log &amp; Versi</a>
      </nav>
    </div>
  </header>

  <main class="container main-content">
    <?php if ($flash): ?>
      <div class="alert alert-<?= e($flash['type']) ?>">
        <?= e($flash['message']) ?>
      </div>
    <?php endif; ?>
