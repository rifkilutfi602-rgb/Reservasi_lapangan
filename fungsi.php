<?php
// fungsi.php - Fungsi bantu yang dipakai di banyak halaman

date_default_timezone_set("Asia/Jakarta");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const DAFTAR_STATUS_LAPANGAN = ["Tersedia", "Perawatan"];
const JAM_BUKA   = 0;   // lapangan buka 24 jam (00.00)
const JAM_TUTUP  = 24;  // lapangan tutup pukul 24.00
const MAKS_DURASI = 4;  // maksimal 4 jam per reservasi

// Mengamankan teks sebelum dicetak ke HTML (cegah XSS)
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}

function rupiah($angka)
{
    return "Rp " . number_format((int) $angka, 0, ",", ".");
}

function tanggal_indo($tanggal)
{
    return $tanggal ? date("d/m/Y", strtotime($tanggal)) : "-";
}

function tanggal_valid($tanggal)
{
    $d = DateTime::createFromFormat("Y-m-d", $tanggal);
    return $d && $d->format("Y-m-d") === $tanggal;
}

// 8 menjadi "08.00"
function jam_format($jam)
{
    return sprintf("%02d.00", (int) $jam);
}

function redirect($url)
{
    header("Location: " . $url);
    exit;
}

// Pesan sekali tampil. $tipe: "sukses" atau "gagal". $pesan: teks atau array teks
function set_flash($tipe, $pesan)
{
    $_SESSION["flash"] = ["tipe" => $tipe, "pesan" => $pesan];
}

function ambil_flash()
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

// Menyimpan isian form agar tidak hilang saat validasi gagal
function simpan_old($data)
{
    $_SESSION["old"] = $data;
}

function ambil_old()
{
    $old = $_SESSION["old"] ?? [];
    unset($_SESSION["old"]);
    return $old;
}

// Kelas warna badge sesuai status
function kelas_status($status)
{
    switch ($status) {
        case "Tersedia":   return "badge-tersedia";
        case "Dipesan":    return "badge-dipesan";
        case "Selesai":    return "badge-selesai";
        case "Dibatalkan": return "badge-batal";
        default:           return "badge-perawatan";
    }
}
