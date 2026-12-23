<?php
require_once __DIR__ . "/fungsi.php";

// Sudah login? langsung ke data lapangan
if (isset($_SESSION["user_id"])) {
    redirect("data_lapangan.php");
}
$flash = ambil_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk - ArenaKu</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<script src="assets/js/script.js" defer></script>
</head>
<body class="halaman-login">

<div class="login-wrap">
    <section class="login-visual" aria-hidden="true">
        <svg class="lapangan-svg" viewBox="0 0 240 150" xmlns="http://www.w3.org/2000/svg">
            <rect class="rumput" x="4" y="4" width="232" height="142" rx="10"/>
            <rect class="garis-lap" x="16" y="16" width="208" height="118"/>
            <line class="garis-lap" x1="120" y1="16" x2="120" y2="134"/>
            <circle class="garis-lap" cx="120" cy="75" r="22"/>
            <rect class="garis-lap" x="16" y="45" width="34" height="60"/>
            <rect class="garis-lap" x="190" y="45" width="34" height="60"/>
        </svg>
        <h2>Main bola mini, jadwal aman tanpa bentrok.</h2>
        <p>Kelola lapangan bola mini, jadwal, dan reservasi dari satu tempat.</p>
    </section>

    <section class="login-form-wrap">
        <h1>Masuk ke ArenaKu</h1>
        <p class="subtitle">Gunakan akun admin untuk mengelola reservasi.</p>

        <?php if ($flash) { ?>
            <div class="alert alert-<?= e($flash["tipe"]) ?>" role="alert"><?= e(is_array($flash["pesan"]) ? implode(" ", $flash["pesan"]) : $flash["pesan"]) ?></div>
        <?php } ?>

        <form action="proses_login.php" method="post" class="form">
            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" maxlength="50" required autofocus autocomplete="username">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-aksi">
                    <input type="password" id="password" name="password" maxlength="100" required autocomplete="current-password">
                    <button type="button" class="btn-garis btn-kecil" data-lihat-password="password">Lihat</button>
                </div>
            </div>

            <button type="submit" class="btn btn-penuh">Masuk</button>
        </form>
    </section>
</div>

</body>
</html>
