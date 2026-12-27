<?php
require_once "auth.php";
require_once "fungsi.php";
$page_title = $page_title ?? 'ArenaKu';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?> - ArenaKu</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <a class="brand" href="data_lapangan.php">ArenaKu</a>
      <button type="button" class="nav-toggle" data-nav-toggle aria-expanded="false">Menu</button>
      <nav class="nav" data-nav>
        <a href="data_lapangan.php">Lapangan</a>
        <a href="data_reservasi.php">Reservasi</a>
        <span class="nav-user"><?= e($_SESSION['nama_lengkap'] ?? $_SESSION['username'] ?? 'admin') ?></span>
        <a href="logout.php" class="btn-link" data-confirm="Yakin mau logout?">Keluar</a>
      </nav>
    </div>
  </header>
  <main class="container">
