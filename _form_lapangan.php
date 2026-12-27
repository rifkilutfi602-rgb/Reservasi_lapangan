<?php
// _form_lapangan.php - Form yang dipakai bersama oleh form_lapangan.php (tambah) dan edit_lapangan.php (ubah)
// Variabel dari pemanggil: $data (array isian) dan $mode ("tambah" atau "ubah")
?>
<form action="proses_lapangan.php" method="post" class="form kartu-form" novalidate>
    <?php if ($mode === "ubah") { ?>
        <input type="hidden" name="id" value="<?= e((int) ($data["id"] ?? 0)) ?>">
    <?php } ?>

    <div class="field">
        <label for="nama_lapangan">Nama lapangan</label>
        <input type="text" id="nama_lapangan" name="nama_lapangan" maxlength="60" placeholder="Contoh: Mini Soccer 1"
               value="<?= e($data["nama_lapangan"] ?? "") ?>" required>
    </div>

    <div class="field">
        <label for="harga_per_jam">Harga sewa per jam (Rp)</label>
        <input type="text" id="harga_per_jam" name="harga_per_jam" maxlength="7" inputmode="numeric" placeholder="200000"
               value="<?= e($data["harga_per_jam"] ?? "") ?>" data-angka required>
    </div>

    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
            <?php foreach (DAFTAR_STATUS_LAPANGAN as $s) { ?>
                <option value="<?= e($s) ?>" <?= ($data["status"] ?? "Tersedia") === $s ? "selected" : "" ?>><?= e($s) ?></option>
            <?php } ?>
        </select>
        <small>Lapangan dengan status Perawatan tidak bisa dipesan.</small>
    </div>

    <div class="aksi-form">
        <button type="submit" class="btn"><?= $mode === "ubah" ? "Simpan perubahan" : "Simpan lapangan" ?></button>
        <a class="btn-garis" href="data_lapangan.php">Batal</a>
    </div>
</form>
