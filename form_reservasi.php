<?php
// form_reservasi.php - Form membuat reservasi lapangan
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/fungsi.php";

$old = ambil_old();

// Hanya lapangan yang tersedia (bukan perawatan) yang bisa dipilih
$hasil = mysqli_query($koneksi, "SELECT id, nama_lapangan, harga_per_jam FROM lapangan WHERE status = 'Tersedia' ORDER BY nama_lapangan ASC");
$daftar_lapangan = [];
while ($l = mysqli_fetch_assoc($hasil)) {
    $daftar_lapangan[] = $l;
}

$lapangan_dipilih = $old["lapangan_id"] ?? ($_GET["lapangan_id"] ?? "");
$tanggal          = $old["tanggal"] ?? date("Y-m-d");
$jam_dipilih      = $old["jam_mulai"] ?? JAM_BUKA;
$durasi_dipilih   = $old["durasi"] ?? 1;

$judul = "Buat Reservasi";
$halaman_aktif = "reservasi";
require __DIR__ . "/layout_atas.php";
?>

<div class="judul-halaman">
    <div>
        <h1>Reservasi lapangan bola mini</h1>
        <p class="subtitle">Jadwal yang bentrok dengan reservasi lain otomatis ditolak.</p>
    </div>
</div>

<?php if (count($daftar_lapangan) === 0) { ?>
    <div class="kosong-blok">
        <p>Belum ada lapangan yang tersedia.</p>
        <a class="btn-garis" href="data_lapangan.php">Lihat data lapangan</a>
    </div>
<?php } else { ?>
<form action="proses_reservasi.php" method="post" class="form kartu-form" novalidate>
    <div class="field">
        <label for="lapangan_id">Lapangan</label>
        <select id="lapangan_id" name="lapangan_id" required>
            <option value="" data-harga="0">Pilih lapangan</option>
            <?php foreach ($daftar_lapangan as $l) { ?>
                <option value="<?= (int) $l["id"] ?>" data-harga="<?= (int) $l["harga_per_jam"] ?>"
                    <?= (string) $lapangan_dipilih === (string) $l["id"] ? "selected" : "" ?>>
                    <?= e($l["nama_lapangan"]) ?> (<?= rupiah($l["harga_per_jam"]) ?>/jam)
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="field">
        <label for="nama_pemesan">Nama pemesan</label>
        <input type="text" id="nama_pemesan" name="nama_pemesan" maxlength="100" value="<?= e($old["nama_pemesan"] ?? "") ?>" required>
    </div>

    <div class="field">
        <label for="no_hp">Nomor HP</label>
        <input type="text" id="no_hp" name="no_hp" maxlength="13" inputmode="numeric" placeholder="08123456789"
               value="<?= e($old["no_hp"] ?? "") ?>" data-angka required>
    </div>

    <div class="field">
        <label for="tanggal">Tanggal main</label>
        <input type="date" id="tanggal" name="tanggal" min="<?= date("Y-m-d") ?>" value="<?= e($tanggal) ?>" required>
    </div>

    <div class="field-baris">
        <div class="field">
            <label for="jam_mulai">Jam mulai</label>
            <select id="jam_mulai" name="jam_mulai" required>
                <?php for ($j = JAM_BUKA; $j < JAM_TUTUP; $j++) { ?>
                    <option value="<?= $j ?>" <?= (int) $jam_dipilih === $j ? "selected" : "" ?>><?= jam_format($j) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="field">
            <label for="durasi">Durasi</label>
            <select id="durasi" name="durasi" required>
                <?php for ($d = 1; $d <= MAKS_DURASI; $d++) { ?>
                    <option value="<?= $d ?>" <?= (int) $durasi_dipilih === $d ? "selected" : "" ?>><?= $d ?> jam</option>
                <?php } ?>
            </select>
        </div>
    </div>

    <p class="info-jam" id="info-jam" data-tutup="<?= JAM_TUTUP ?>"></p>

    <div class="estimasi">
        <span>Perkiraan total biaya</span>
        <strong id="estimasi">Rp 0</strong>
    </div>

    <div class="aksi-form">
        <button type="submit" class="btn">Simpan reservasi</button>
        <a class="btn-garis" href="data_reservasi.php">Batal</a>
    </div>
</form>
<?php } ?>

<?php
require __DIR__ . "/layout_bawah.php";
mysqli_close($koneksi);
