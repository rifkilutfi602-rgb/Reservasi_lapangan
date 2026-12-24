<?php
mysqli_connect(MYSQLI_REPORT_OFF);

$db_host = "Localhost";
$db_user ="root";
$db_pass = "";
$db_name = "pwduas";

$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$koneksi)
    {
        die("koneksi gagal:" . htmlspecialchars(mysqli_connect_error()));
    }else {
        echo "Koneksi Berhasil";
    }

    mysqli_set_charset($koneksi, "utf8");