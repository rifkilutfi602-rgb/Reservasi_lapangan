<?php
// buat_admin.php - Membuat akun admin pertama. Jalankan SEKALI lewat browser,
// lalu HAPUS file ini dari folder proyek.
require_once __DIR__ . "/koneksi.php";

$username     = "admin";
$password     = "admin123";
$nama_lengkap = "Administrator";

// Cek apakah username sudah ada
$cek = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
mysqli_stmt_bind_param($cek, "s", $username);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);
$sudah_ada = mysqli_stmt_num_rows($cek) > 0;
mysqli_stmt_close($cek);

if ($sudah_ada) {
    die("User '" . htmlspecialchars($username) . "' sudah ada. Hapus file buat_admin.php.");
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($koneksi, "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama_lengkap);

if (mysqli_stmt_execute($stmt)) {
    echo "User '" . htmlspecialchars($username) . "' berhasil ditambahkan. Hapus file buat_admin.php sekarang.";
} else {
    echo "Gagal: " . htmlspecialchars(mysqli_stmt_error($stmt));
}
