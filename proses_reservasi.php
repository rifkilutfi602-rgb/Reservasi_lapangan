<?php
// proses_reservasi.php - Validasi, cek bentrok jadwal, lalu simpan reservasi
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/fungsi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("form_reservasi.php");
}

$lapangan_id  = trim($_POST["lapangan_id"] ?? "");
$nama_pemesan = trim($_POST["nama_pemesan"] ?? "");
$no_hp        = trim($_POST["no_hp"] ?? "");
$tanggal      = trim($_POST["tanggal"] ?? "");
$jam_mulai    = trim($_POST["jam_mulai"] ?? "");
$durasi       = trim($_POST["durasi"] ?? "");

// 1. Validasi di sisi server
$errors = [];

if ($lapangan_id === "" || !ctype_digit($lapangan_id) || (int) $lapangan_id <= 0) {
    $errors[] = "Lapangan wajib dipilih.";
}

if ($nama_pemesan === "") {
    $errors[] = "Nama pemesan tidak boleh kosong.";
} elseif (mb_strlen($nama_pemesan) > 100) {
    $errors[] = "Nama pemesan maksimal 100 karakter.";
}

if ($no_hp === "") {
    $errors[] = "Nomor HP tidak boleh kosong.";
} elseif (!ctype_digit($no_hp)) {
    $errors[] = "Nomor HP hanya boleh berisi angka.";
} elseif (strlen($no_hp) < 10 || strlen($no_hp) > 13) {
    $errors[] = "Nomor HP harus 10 sampai 13 digit.";
}

if (!tanggal_valid($tanggal)) {
    $errors[] = "Tanggal tidak valid.";
} elseif ($tanggal < date("Y-m-d")) {
    $errors[] = "Tanggal tidak boleh sebelum hari ini.";
}

$jam_ok = ($jam_mulai !== "" && ctype_digit($jam_mulai));
$dur_ok = ($durasi !== "" && ctype_digit($durasi));

if (!$jam_ok || (int) $jam_mulai < JAM_BUKA || (int) $jam_mulai >= JAM_TUTUP) {
    $errors[] = "Jam mulai harus antara " . jam_format(JAM_BUKA) . " dan " . jam_format(JAM_TUTUP - 1) . ".";
    $jam_ok = false;
}
if (!$dur_ok || (int) $durasi < 1 || (int) $durasi > MAKS_DURASI) {
    $errors[] = "Durasi harus 1 sampai " . MAKS_DURASI . " jam.";
    $dur_ok = false;
}

if ($jam_ok && $dur_ok) {
    if ((int) $jam_mulai + (int) $durasi > JAM_TUTUP) {
        $errors[] = "Reservasi melewati jam tutup (" . jam_format(JAM_TUTUP) . "). Kurangi durasi atau majukan jam mulai.";
    }
    if (tanggal_valid($tanggal) && $tanggal === date("Y-m-d") && (int) $jam_mulai <= (int) date("G")) {
        $errors[] = "Jam mulai sudah lewat. Pilih jam setelah " . jam_format((int) date("G")) . ".";
    }
}

if (!empty($errors)) {
    simpan_old($_POST);
    set_flash("gagal", $errors);
    redirect("form_reservasi.php");
}

$lapangan_id = (int) $lapangan_id;
$jam_mulai   = (int) $jam_mulai;
$durasi      = (int) $durasi;
$jam_selesai = $jam_mulai + $durasi;

// 2. Satu transaksi: cek bentrok dan simpan tidak boleh terpisah
mysqli_begin_transaction($koneksi);

// Kunci baris lapangan supaya dua reservasi tidak masuk bersamaan
$stmt = mysqli_prepare($koneksi, "SELECT harga_per_jam, status FROM lapangan WHERE id = ? FOR UPDATE");
mysqli_stmt_bind_param($stmt, "i", $lapangan_id);
mysqli_stmt_execute($stmt);
$lapangan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$lapangan || $lapangan["status"] !== "Tersedia") {
    mysqli_rollback($koneksi);
    simpan_old($_POST);
    set_flash("gagal", "Lapangan tidak tersedia. Pilih lapangan lain.");
    redirect("form_reservasi.php");
}

// Bentrok bila jam mulai lama < jam selesai baru DAN jam selesai lama > jam mulai baru
$stmt = mysqli_prepare($koneksi,
    "SELECT COUNT(*) AS jml FROM reservasi
     WHERE lapangan_id = ? AND tanggal = ? AND status = 'Dipesan'
       AND jam_mulai < ? AND (jam_mulai + durasi) > ?");
mysqli_stmt_bind_param($stmt, "isii", $lapangan_id, $tanggal, $jam_selesai, $jam_mulai);
mysqli_stmt_execute($stmt);
$bentrok = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))["jml"];
mysqli_stmt_close($stmt);

if ($bentrok > 0) {
    mysqli_rollback($koneksi);
    simpan_old($_POST);
    set_flash("gagal", "Jadwal bentrok dengan reservasi lain pada " . tanggal_indo($tanggal) . " pukul " . jam_format($jam_mulai) . " - " . jam_format($jam_selesai) . ". Pilih jam atau lapangan lain.");
    redirect("form_reservasi.php");
}

$total = (int) $lapangan["harga_per_jam"] * $durasi;

$stmt = mysqli_prepare($koneksi,
    "INSERT INTO reservasi (lapangan_id, nama_pemesan, no_hp, tanggal, jam_mulai, durasi, total_biaya)
     VALUES (?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "isssiii", $lapangan_id, $nama_pemesan, $no_hp, $tanggal, $jam_mulai, $durasi, $total);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($ok) {
    mysqli_commit($koneksi);
    set_flash("sukses", "Reservasi tersimpan. Total biaya " . rupiah($total) . ".");
    redirect("data_reservasi.php?tanggal=" . urlencode($tanggal));
}

mysqli_rollback($koneksi);
simpan_old($_POST);
set_flash("gagal", "Reservasi gagal disimpan. Coba lagi.");
redirect("form_reservasi.php");
