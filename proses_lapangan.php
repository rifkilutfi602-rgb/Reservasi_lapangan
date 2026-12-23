<?php
// proses_lapangan.php - Memvalidasi form lapangan, lalu INSERT (tambah) atau UPDATE (ubah)
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/fungsi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("data_lapangan.php");
}

// 1. Ambil data
$id            = $_POST["id"] ?? "";
$mode_ubah     = $id !== "";
$nama_lapangan = trim($_POST["nama_lapangan"] ?? "");
$harga         = trim($_POST["harga_per_jam"] ?? "");
$status        = trim($_POST["status"] ?? "");

if ($mode_ubah && (!ctype_digit((string) $id) || (int) $id <= 0)) {
    set_flash("gagal", "ID lapangan tidak valid.");
    redirect("data_lapangan.php");
}

// 2. Validasi di sisi server
$errors = [];

if ($nama_lapangan === "") {
    $errors[] = "Nama lapangan tidak boleh kosong.";
} elseif (mb_strlen($nama_lapangan) < 3 || mb_strlen($nama_lapangan) > 60) {
    $errors[] = "Nama lapangan harus 3 sampai 60 karakter.";
}

if ($harga === "" || !ctype_digit($harga)) {
    $errors[] = "Harga sewa harus berupa angka.";
} elseif ((int) $harga < 50000 || (int) $harga > 1000000) {
    $errors[] = "Harga sewa per jam harus antara Rp 50.000 dan Rp 1.000.000.";
}

if (!in_array($status, DAFTAR_STATUS_LAPANGAN, true)) {
    $errors[] = "Status lapangan tidak valid.";
}

$alamat_form = $mode_ubah ? "edit_lapangan.php?id=" . (int) $id : "form_lapangan.php";

if (!empty($errors)) {
    simpan_old($_POST);
    set_flash("gagal", $errors);
    redirect($alamat_form);
}

// 3. Simpan ke database
$harga_int = (int) $harga;

if ($mode_ubah) {
    $id_int = (int) $id;
    $stmt = mysqli_prepare($koneksi, "UPDATE lapangan SET nama_lapangan = ?, harga_per_jam = ?, status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "sisi", $nama_lapangan, $harga_int, $status, $id_int);
    $pesan_sukses = "Data lapangan berhasil diperbarui.";
} else {
    $stmt = mysqli_prepare($koneksi, "INSERT INTO lapangan (nama_lapangan, harga_per_jam, status) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sis", $nama_lapangan, $harga_int, $status);
    $pesan_sukses = "Lapangan berhasil ditambahkan.";
}

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    set_flash("sukses", $pesan_sukses);
    redirect("data_lapangan.php");
}

// Gagal: 1062 = nama lapangan duplikat
$kode_error = mysqli_stmt_errno($stmt);
mysqli_stmt_close($stmt);
simpan_old($_POST);

if ($kode_error === 1062) {
    set_flash("gagal", "Nama lapangan \"$nama_lapangan\" sudah dipakai.");
} else {
    set_flash("gagal", "Data gagal disimpan. Coba lagi.");
}
redirect($alamat_form);
