<?php
// koneksi.php - Menghubungkan PHP dengan database uaspwdsms3 (MySQLi procedural)

// Matikan exception bawaan PHP 8.1+ agar kesalahan bisa diperiksa dengan if
mysqli_report(MYSQLI_REPORT_OFF);

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "pwduas";

$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$koneksi) {
    die("Koneksi gagal: " . htmlspecialchars(mysqli_connect_error()));
}

// Pastikan huruf dan simbol tersimpan dengan benar
mysqli_set_charset($koneksi, "utf8mb4");
// Catatan: jangan ada echo di file ini, karena akan merusak header("Location: ...")
