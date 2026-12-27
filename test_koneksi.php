<?php
// test_koneksi.php - Menguji koneksi PHP ke MySQL (hapus file ini sebelum dipublikasikan)
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/fungsi.php";

$versi_server = mysqli_get_server_info($koneksi);
mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tes Koneksi Database</title>
<link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>
<main class="container">
    <h1>Tes Koneksi Database</h1>
    <div class="alert alert-sukses">Koneksi ke MySQL berhasil.</div>
    <table class="tabel-info">
        <tr><td>Host</td><td><?= e($db_host) ?></td></tr>
        <tr><td>Database</td><td><?= e($db_name) ?></td></tr>
        <tr><td>Versi server</td><td><?= e($versi_server) ?></td></tr>
    </table>
</main>
</body>
</html>
