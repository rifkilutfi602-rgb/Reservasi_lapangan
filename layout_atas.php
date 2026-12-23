<?php
// layout_atas.php - Bagian atas halaman (head + navbar + pesan flash)
// Variabel yang diisi halaman pemanggil: $judul, $halaman_aktif ("lapangan" atau "reservasi")
$judul         = $judul ?? "ArenaKu";
$halaman_aktif = $halaman_aktif ?? "";
$flash         = ambil_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> - ArenaKu</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<script src="assets/js/script.js" defer></script>
</head>
<body>

<header class="navbar">
    <div class="navbar-isi">
        <a class="brand" href="data_lapangan.php">
            <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="3"/><circle cx="12" cy="12" r="2.5" fill="currentColor"/></svg>
            ArenaKu
        </a>

        <nav class="menu" aria-label="Menu utama">
            <a href="data_lapangan.php"  class="<?= $halaman_aktif === "lapangan" ? "aktif" : "" ?>">Lapangan</a>
            <a href="data_reservasi.php" class="<?= $halaman_aktif === "reservasi" ? "aktif" : "" ?>">Reservasi</a>
        </nav>

        <div class="akun">
            <span class="nama-user"><?= e($_SESSION["nama_lengkap"] ?? "") ?></span>
            <form action="logout.php" method="post">
                <button type="submit" class="btn-garis btn-kecil">Keluar</button>
            </form>
        </div>
    </div>
</header>

<main class="container">
<?php if ($flash) { ?>
    <div class="alert alert-<?= e($flash["tipe"]) ?>" role="alert">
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
