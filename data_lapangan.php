<?php
// data_lapangan.php - Menampilkan daftar lapangan
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/fungsi.php";

$hasil = mysqli_query($koneksi, "SELECT * FROM lapangan ORDER BY nama_lapangan ASC");
if (!$hasil) {
    die("Data gagal ditampilkan: " . e(mysqli_error($koneksi)));
}
$jumlah = mysqli_num_rows($hasil);

// Ringkasan jumlah lapangan per status
$ringkas = ["Tersedia" => 0, "Perawatan" => 0];
$q = mysqli_query($koneksi, "SELECT status, COUNT(*) AS jml FROM lapangan GROUP BY status");
while ($r = mysqli_fetch_assoc($q)) {
    $ringkas[$r["status"]] = (int) $r["jml"];
}

// Reservasi aktif hari ini
$hari_ini = date("Y-m-d");
$q = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM reservasi WHERE tanggal = '$hari_ini' AND status = 'Dipesan'");
$reservasi_hari_ini = (int) mysqli_fetch_assoc($q)["jml"];

$judul = "Data Lapangan";
$halaman_aktif = "lapangan";
require __DIR__ . "/layout_atas.php";
?>

<div class="judul-halaman">
    <div>
        <h1>Data lapangan</h1>
        <p class="subtitle">Lapangan bola mini yang bisa dipesan, buka pukul <?= jam_format(JAM_BUKA) ?> sampai <?= jam_format(JAM_TUTUP) ?>.</p>
    </div>
    <a class="btn" href="form_lapangan.php">Tambah lapangan</a>
</div>

<div class="ringkasan">
    <div><span>Total lapangan</span><strong><?= $jumlah ?></strong></div>
    <div><span>Tersedia</span><strong><?= $ringkas["Tersedia"] ?></strong></div>
    <div><span>Perawatan</span><strong><?= $ringkas["Perawatan"] ?></strong></div>
    <div><span>Reservasi hari ini</span><strong><?= $reservasi_hari_ini ?></strong></div>
</div>

<div class="toolbar">
    <label for="cari" class="sr-only">Cari lapangan</label>
    <input type="search" id="cari" class="input-cari" placeholder="Cari nama lapangan" data-tabel="tabel-lapangan">
</div>

<div class="tabel-wrap">
    <table id="tabel-lapangan">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama lapangan</th>
                <th>Harga per jam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($jumlah === 0) { ?>
            <tr class="baris-kosong"><td colspan="5">Belum ada lapangan. Tambahkan lapangan pertama lewat tombol di atas.</td></tr>
        <?php } else {
            $no = 1;
            while ($l = mysqli_fetch_assoc($hasil)) { ?>
            <tr>
                <td class="no"><?= $no++ ?></td>
                <td><strong><?= e($l["nama_lapangan"]) ?></strong></td>
                <td><?= rupiah($l["harga_per_jam"]) ?></td>
                <td><span class="badge <?= kelas_status($l["status"]) ?>"><?= e($l["status"]) ?></span></td>
                <td class="aksi">
                    <?php if ($l["status"] === "Tersedia") { ?>
                        <a class="btn btn-kecil" href="form_reservasi.php?lapangan_id=<?= (int) $l["id"] ?>">Pesan</a>
                    <?php } ?>
                    <a class="btn-garis btn-kecil" href="edit_lapangan.php?id=<?= (int) $l["id"] ?>">Edit</a>
                    <form action="hapus_lapangan.php" method="post" data-konfirmasi="Hapus lapangan <?= e($l["nama_lapangan"]) ?>?">
                        <input type="hidden" name="id" value="<?= (int) $l["id"] ?>">
                        <button type="submit" class="btn-bahaya btn-kecil">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php }
        } ?>
        </tbody>
    </table>
</div>

<?php
require __DIR__ . "/layout_bawah.php";
mysqli_close($koneksi);
