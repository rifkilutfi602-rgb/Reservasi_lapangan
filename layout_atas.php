<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/fungsi.php";
$page_title    = $judul ?? $page_title ?? "ArenaKu";
$halaman_aktif = $halaman_aktif ?? "";
$flash         = ambil_flash();
$nama_user     = $_SESSION["nama_lengkap"] ?? $_SESSION["username"] ?? "admin";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?> - ArenaKu</title>
  <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <a class="brand" href="data_lapangan.php">ArenaKu</a>
      <button type="button" class="nav-toggle" data-nav-toggle aria-expanded="false">Menu</button>
      <nav class="nav" data-nav>
        <div class="nav-links">
          <a href="data_lapangan.php" class="<?= $halaman_aktif === "lapangan" ? "aktif" : "" ?>">Lapangan</a>
          <a href="data_reservasi.php" class="<?= $halaman_aktif === "reservasi" ? "aktif" : "" ?>">Reservasi</a>
        </div>
        <div class="nav-account">
          <span class="nav-user"><?= e($nama_user) ?></span>
          <a href="logout.php" class="btn-logout" data-confirm="Yakin mau logout?">Logout</a>
        </div>
      </nav>
    </div>
  </header>
  <main class="container">
    <?php if ($flash) { ?>
      <div class="alert alert-<?= e($flash["tipe"]) ?>">
        <?php if (is_array($flash["pesan"])) { ?>
          <ul>
            <?php foreach ($flash["pesan"] as $pesan) { ?>
              <li><?= e($pesan) ?></li>
            <?php } ?>
          </ul>
        <?php } else { ?>
          <?= e($flash["pesan"]) ?>
        <?php } ?>
      </div>
    <?php } ?>