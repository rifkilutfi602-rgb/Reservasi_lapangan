<?php
require_once __DIR__ . "/fungsi.php";
require_once __DIR__ . "/koneksi.php";

// 1. Hanya terima pengiriman form (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("login.php");
}

// 2. Ambil input
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? ""; // jangan di-trim

if ($username === "" || $password === "") {
    set_flash("gagal", "Username dan password wajib diisi.");
    redirect("login.php");
}

// 3. Cari user
$stmt = mysqli_prepare($koneksi, "SELECT id, username, password, nama_lengkap FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$user  = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

// 4. Verifikasi password (pesan error sengaja dibuat umum)
if ($user && password_verify($password, $user["password"])) {
    session_regenerate_id(true); // cegah session fixation

    $_SESSION["user_id"]      = $user["id"];
    $_SESSION["username"]     = $user["username"];
    $_SESSION["nama_lengkap"] = $user["nama_lengkap"];

    redirect("data_lapangan.php");
}

set_flash("gagal", "Username atau password salah.");
redirect("login.php");
