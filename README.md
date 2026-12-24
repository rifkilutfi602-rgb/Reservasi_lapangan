<<<<<<< HEAD
# ArenaKu - Reservasi Lapangan Bola Mini

Proyek PHP + MySQLi, database `uaspwdsms3`. Dikerjakan 3 orang, tiap orang memegang file dan tabelnya sendiri.

## Tim

| Nama | Peran | Bagian |
|---|---|---|
| Rifky | Project Manager (PM), pemilik repo | Orang 1 - Dasar dan Login |
| Farah | Anggota | Orang 2 - Modul Lapangan |
| Akbar | Anggota | Orang 3 - Modul Reservasi |

Tugas PM (Rifky): membuat repo dan mengundang anggota, mengecek hasil kerja, merge pull request, dan memastikan
semua bagian tergabung dan jalan sebelum dikumpulkan.

## Pembagian Tugas

**Orang 1 - Rifky (PM) - Dasar dan Login**
- Tabel: `users`
- File: `koneksi.php`, `fungsi.php`, `auth.php`, `login.php`, `proses_login.php`, `logout.php`, `buat_admin.php`, `test_koneksi.php`, `layout_atas.php`, `layout_bawah.php`
- Tampilan: `assets/css/style.css`, `assets/js/script.js`
- Tugas: koneksi database, login, logout, proteksi halaman

**Orang 2 - Farah - Modul Lapangan**
- Tabel: `lapangan`
- File: `data_lapangan.php`, `form_lapangan.php`, `edit_lapangan.php`, `_form_lapangan.php`, `proses_lapangan.php`, `hapus_lapangan.php`
- Tugas: tampil, tambah, ubah, hapus, dan cari data lapangan

**Orang 3 - Akbar - Modul Reservasi**
- Tabel: `reservasi`
- File: `data_reservasi.php`, `form_reservasi.php`, `proses_reservasi.php`, `proses_status.php`
- Tugas: buat reservasi, cek jadwal bentrok, hitung total biaya, tandai Selesai atau Dibatalkan

## Repository GitHub

Nama repo: `lapangan_bola` (https://github.com/rifkilutfi602-rgb/lapangan_bola)

### 1. Membuat repo (dikerjakan Rifky sebagai PM, sekali saja)

Di github.com klik **New repository**, lalu isi:

| Isian | Nilai |
|---|---|
| Owner | akun Rifky |
| Repository name | `lapangan_bola` |
| Description | `Buat UAS PWD Semester 3` |
| Visibility | Public |
| Add README | On |
| Add .gitignore | No .gitignore |
| Add license | No license |
| Hash algorithm | SHA-1 (bawaan, jangan diubah) |

Klik **Create repository**.

### 2. Mengundang anggota (Rifky)

Di repo: **Settings** > **Collaborators** > **Add people**, lalu masukkan username GitHub Farah dan Akbar.
Mereka menerima undangan lewat email, dan harus klik **Accept invitation** dulu.

### 3. Mengisi proyek awal (Rifky)

Pasang Git dulu (https://git-scm.com). Pertama kali memakai Git, jalankan sekali:

```
git config --global user.name "Nama Anda"
git config --global user.email "email@anda.com"
```

Lalu di terminal:

```
cd C:\laragon\www
git clone https://github.com/rifkilutfi602-rgb/lapangan_bola.git uas-pwdsms3
```

Salin seluruh isi folder `gabungan-siap-jalan` ke dalam `C:\laragon\www\uas-pwdsms3` (timpa README.md bawaan GitHub), lalu:

```
cd uas-pwdsms3
git add .
git commit -m "Proyek awal"
git push
```

### 4. Cara kerja Rifky, Farah, dan Akbar

Sekali di awal, ambil proyek dari GitHub:

```
cd C:\laragon\www
git clone https://github.com/rifkilutfi602-rgb/lapangan_bola.git uas-pwdsms3
cd uas-pwdsms3
git checkout -b orang-2
```

(Rifky memakai `orang-1`, Farah `orang-2`, Akbar `orang-3`.)

Setiap selesai mengerjakan sesuatu:

```
git add .
git commit -m "Tulis apa yang dikerjakan"
git push -u origin orang-2
```

Lalu buka repo di GitHub, klik **Compare & pull request**, dan Rifky (PM) menekan **Merge pull request**.
Karena tiap orang hanya mengubah file bagiannya sendiri, merge tidak akan bentrok.

Setelah ada yang di-merge, semua orang memperbarui kodenya:

```
git checkout main
git pull
git checkout orang-2
git merge main
```

Kalau `git push` ditolak dengan pesan "rejected", jalankan `git pull` dulu, lalu push lagi.

## Database di Laragon

1. Start All di Laragon, buka `http://localhost/phpmyadmin`.
2. Tab **SQL**, jalankan berurutan: `database/01_dasar_users.sql`, lalu `02_lapangan.sql`, lalu `03_reservasi.sql`.
   (Atau cukup `00_semua_sekaligus.sql` sekali jalan.)
3. Mengulang dari awal: jalankan `99_hapus_database.sql`, lalu ulangi langkah 2.

Di dalam repo, file SQL gabungan ada di `database.sql`.

## Menjalankan

1. Pastikan proyek ada di `C:\laragon\www\uas-pwdsms3`.
2. Buka `http://localhost/uas-pwdsms3/buat_admin.php` sekali, lalu hapus file itu.
3. Login di `http://localhost/uas-pwdsms3/login.php` dengan `admin` / `admin123`.

## Aturan Kerja

- Edit hanya file bagian sendiri (ada komentar `Penanggung jawab` di baris kedua tiap file).
- Butuh fungsi baru di `fungsi.php`? Minta ke Rifky (Orang 1).
- Jangan langsung push ke `main`, selalu lewat branch dan pull request.
=======
# Reservasi_lapangan
>>>>>>> ba05d9bfbc1ff4309d4b4df8d57de8bc072f2921
