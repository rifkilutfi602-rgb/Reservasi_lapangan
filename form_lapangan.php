<?php
// form_lapangan.php - Form tambah lapangan
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/fungsi.php";

$data = ambil_old(); // isian sebelumnya bila validasi gagal
$mode = "tambah";

$judul = "Tambah Lapangan";
$halaman_aktif = "lapangan";
require __DIR__ . "/layout_atas.php";
?>

<div class="judul-halaman">
    <div>
        <h1>Tambah lapangan</h1>
        <p class="subtitle">Isi data lapangan bola mini yang akan disewakan.</p>
    </div>
</div>

<?php
require __DIR__ . "/_form_lapangan.php";
require __DIR__ . "/layout_bawah.php";
