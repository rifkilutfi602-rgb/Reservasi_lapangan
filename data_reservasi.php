<?php
// data_reservasi.php - Daftar reservasi, bisa difilter per tanggal
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/fungsi.php";

$tanggal = trim($_GET["tanggal"] ?? "");
if ($tanggal !== "" && !tanggal_valid($tanggal)) {
    $tanggal = "";
}

$sql = "SELECT r.*, l.nama_lapangan
        FROM reservasi r
        JOIN lapangan l ON l.id = r.lapangan_id";

if ($tanggal !== "") {
    $stmt = mysqli_prepare($koneksi, $sql . " WHERE r.tanggal = ? ORDER BY r.jam_mulai ASC, r.id ASC");
    mysqli_stmt_bind_param($stmt, "s", $tanggal);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} else {
    $hasil = mysqli_query($koneksi, $sql . " ORDER BY r.tanggal DESC, r.jam_mulai ASC, r.id DESC");
}
if (!$hasil) {
    die("Data gagal ditampilkan: " . e(mysqli_error($koneksi)));
}
$jumlah = mysqli_num_rows($hasil);

$judul = "Reservasi";
$halaman_aktif = "reservasi";
require __DIR__ . "/layout_atas.php";
?>

<div class="judul-halaman">
    <div>
        <h1>Reservasi lapangan bola mini</h1>
        <p class="subtitle"><?= $tanggal !== "" ? "Jadwal tanggal " . tanggal_indo($tanggal) . "." : "Semua reservasi, terbaru di atas." ?></p>
    </div>
    <a class="btn" href="form_reservasi.php">Buat reservasi</a>
</div>

<div class="toolbar toolbar-baris">
    <form method="get" class="filter-tanggal">
        <label for="tanggal" class="sr-only">Filter tanggal</label>
        <input type="date" id="tanggal" name="tanggal" value="<?= e($tanggal) ?>">
        <button type="submit" class="btn-garis btn-kecil">Tampilkan</button>
        <?php if ($tanggal !== "") { ?>
            <a class="btn-garis btn-kecil" href="data_reservasi.php">Semua tanggal</a>
        <?php } ?>
    </form>

    <div>
        <label for="cari" class="sr-only">Cari reservasi</label>
        <input type="search" id="cari" class="input-cari" placeholder="Cari pemesan, lapangan, atau status" data-tabel="tabel-reservasi">
    </div>
</div>

<div class="tabel-wrap">
    <table id="tabel-reservasi">
        <thead>
            <tr>
                <th>No.</th>
                <th>Pemesan</th>
                <th>No. HP</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Total biaya</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($jumlah === 0) { ?>
            <tr class="baris-kosong"><td colspan="9">Belum ada reservasi<?= $tanggal !== "" ? " pada tanggal ini" : "" ?>.</td></tr>
        <?php } else {
            $no = 1;
            while ($r = mysqli_fetch_assoc($hasil)) { ?>
            <tr>
                <td class="no"><?= $no++ ?></td>
                <td><?= e($r["nama_pemesan"]) ?></td>
                <td><?= e($r["no_hp"]) ?></td>
                <td><strong><?= e($r["nama_lapangan"]) ?></strong></td>
                <td><?= tanggal_indo($r["tanggal"]) ?></td>
                <td>
                    <?= jam_format($r["jam_mulai"]) ?> - <?= jam_format($r["jam_mulai"] + $r["durasi"]) ?><br>
                    <small><?= (int) $r["durasi"] ?> jam</small>
                </td>
                <td><?= rupiah($r["total_biaya"]) ?></td>
                <td><span class="badge <?= kelas_status($r["status"]) ?>"><?= e($r["status"]) ?></span></td>
                <td class="aksi">
                    <?php if ($r["status"] === "Dipesan") { ?>
                    <form action="proses_status.php" method="post" data-konfirmasi="Tandai reservasi <?= e($r["nama_pemesan"]) ?> sudah selesai?">
                        <input type="hidden" name="id" value="<?= (int) $r["id"] ?>">
                        <input type="hidden" name="aksi" value="selesai">
                        <button type="submit" class="btn btn-kecil">Selesai</button>
                    </form>
                    <form action="proses_status.php" method="post" data-konfirmasi="Batalkan reservasi <?= e($r["nama_pemesan"]) ?>?">
                        <input type="hidden" name="id" value="<?= (int) $r["id"] ?>">
                        <input type="hidden" name="aksi" value="batal">
                        <button type="submit" class="btn-bahaya btn-kecil">Batalkan</button>
                    </form>
                    <?php } else { ?>
                        <span class="redup">-</span>
                    <?php } ?>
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
