<?php
// hapus_lapangan.php - Menghapus lapangan berdasarkan id (POST)
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/fungsi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("data_lapangan.php");
}

$id = $_POST["id"] ?? "";
if (!ctype_digit((string) $id) || (int) $id <= 0) {
    set_flash("gagal", "ID lapangan tidak valid.");
    redirect("data_lapangan.php");
}
$id = (int) $id;

$stmt = mysqli_prepare($koneksi, "DELETE FROM lapangan WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    set_flash("sukses", "Lapangan berhasil dihapus.");
} elseif (mysqli_stmt_errno($stmt) === 1451) {
    // 1451 = masih dipakai di tabel reservasi (foreign key)
    set_flash("gagal", "Lapangan tidak bisa dihapus karena sudah memiliki riwayat reservasi. Ubah statusnya menjadi Perawatan bila tidak ingin dipakai lagi.");
} else {
    set_flash("gagal", "Lapangan gagal dihapus. Coba lagi.");
}

mysqli_stmt_close($stmt);
redirect("data_lapangan.php");
