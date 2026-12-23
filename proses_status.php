<?php
// proses_status.php - Menandai reservasi Selesai atau Dibatalkan (hanya yang masih Dipesan)
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/fungsi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("data_reservasi.php");
}

$id   = $_POST["id"] ?? "";
$aksi = $_POST["aksi"] ?? "";

if (!ctype_digit((string) $id) || (int) $id <= 0) {
    set_flash("gagal", "ID reservasi tidak valid.");
    redirect("data_reservasi.php");
}

if ($aksi === "selesai") {
    $status_baru = "Selesai";
} elseif ($aksi === "batal") {
    $status_baru = "Dibatalkan";
} else {
    set_flash("gagal", "Aksi tidak dikenal.");
    redirect("data_reservasi.php");
}

$id = (int) $id;
$stmt = mysqli_prepare($koneksi, "UPDATE reservasi SET status = ? WHERE id = ? AND status = 'Dipesan'");
mysqli_stmt_bind_param($stmt, "si", $status_baru, $id);
mysqli_stmt_execute($stmt);
$berubah = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

if ($berubah > 0) {
    set_flash("sukses", "Reservasi ditandai " . strtolower($status_baru) . ".");
} else {
    set_flash("gagal", "Reservasi tidak ditemukan atau statusnya sudah berubah.");
}
redirect("data_reservasi.php");
