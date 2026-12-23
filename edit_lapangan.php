<?php
// edit_lapangan.php - Form ubah data lapangan
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/fungsi.php";

$id = $_GET["id"] ?? "";
if (!ctype_digit((string) $id) || (int) $id <= 0) {
    set_flash("gagal", "ID lapangan tidak valid.");
    redirect("data_lapangan.php");
}
$id = (int) $id;

$stmt = mysqli_prepare($koneksi, "SELECT * FROM lapangan WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$data) {
    set_flash("gagal", "Data lapangan tidak ditemukan.");
    redirect("data_lapangan.php");
}

// Bila validasi sebelumnya gagal, tampilkan isian terakhir pengguna
$old = ambil_old();
if ($old) {
    $data = array_merge($data, $old);
    $data["id"] = $id;
}
$mode = "ubah";

$judul = "Edit Lapangan";
$halaman_aktif = "lapangan";
require __DIR__ . "/layout_atas.php";
?>

<div class="judul-halaman">
    <div>
        <h1>Edit lapangan</h1>
        <p class="subtitle"><?= e($data["nama_lapangan"]) ?></p>
    </div>
</div>

<?php
require __DIR__ . "/_form_lapangan.php";
require __DIR__ . "/layout_bawah.php";
