 - Reservasi Lapangan Bola Mini

Aplikasi web reservasi lapangan bola mini dengan PHP dan MySQLi. Nama database: uaspwdsms3. Dikerjakan 3 orang, tiap orang memegang file dan tabelnya sendiri.

Repo GitHub: https://github.com/rifkilutfi602-rgb/Reservasi_lapangan

TIM

Rifky, Project Manager, Orang 1 (Dasar dan Login), branch orang-1

Farah, Orang 2 (Modul Lapangan), branch orang-2

Akbar, Orang 3 (Modul Reservasi), branch orang-3

PEMBAGIAN TUGAS

Orang 1 - Rifky - Dasar dan Login

Tabel: users

File: koneksi.php, fungsi.php, auth.php, login.php, proses_login.php, logout.php, buat_admin.php, test_koneksi.php, layout_atas.php, layout_bawah.php, assets/css/style.css, assets/js/script.js

Tugas: koneksi database, login, logout, proteksi halaman, tampilan. Sebagai PM, Rifky juga mengundang anggota, merge pull request, dan memastikan semua bagian jalan sebelum dikumpulkan.

Orang 2 - Farah - Modul Lapangan

Tabel: lapangan

File: data_lapangan.php, form_lapangan.php, edit_lapangan.php, _form_lapangan.php, proses_lapangan.php, hapus_lapangan.php

Tugas: tampil, tambah, ubah, hapus, dan cari data lapangan.

Orang 3 - Akbar - Modul Reservasi

Tabel: reservasi

File: data_reservasi.php, form_reservasi.php, proses_reservasi.php, proses_status.php

Tugas: buat reservasi, cek jadwal bentrok, hitung total biaya, tandai Selesai atau Dibatalkan.

Detail tugas, cara uji, dan bahan presentasi tiap orang ada di folder tugas. Panduan Git lengkap ada di file PANDUAN_GIT.md.

DATABASE DI LARAGON

1. Start All di Laragon, lalu buka http://localhost/phpmyadmin

2. Klik tab SQL, lalu jalankan isi file ini berurutan: database/01_dasar_users.sql, database/02_lapangan.sql, database/03_reservasi.sql. Atau cukup database/00_semua_sekaligus.sql sekali jalan.

3. Untuk mengulang dari awal, jalankan database/99_hapus_database.sql, lalu ulangi langkah 2.

MENJALANKAN PROYEK

1. Letakkan proyek di C:\laragon\www\uas-pwdsms3

2. Buka http://localhost/uas-pwdsms3/buat_admin.php satu kali untuk membuat akun admin. Jangan hapus file ini di laptop sendiri. Rifky yang menghapusnya dari main sebelum dikumpulkan.

3. Login di http://localhost/uas-pwdsms3/login.php dengan username admin dan password admin123.

MENGAMBIL PROYEK DARI GITHUB

Pertama kali memakai Git, isi nama dan email dulu:

    git config --global user.name "Nama Anda"
    git config --global user.email "email@anda.com"

Ambil proyek dan buat branch sendiri (ganti orang-2 sesuai bagian masing-masing):

    cd C:\laragon\www
    git clone https://github.com/rifkilutfi602-rgb/Reservasi_lapangan.git uas-pwdsms3
    cd uas-pwdsms3
    git checkout -b orang-2

Setiap selesai mengerjakan sesuatu:

    git add .
    git commit -m "Tulis apa yang dikerjakan"
    git push -u origin orang-2

Lalu buka repo di GitHub, klik Compare and pull request, dan Rifky yang menekan Merge pull request.

Setelah ada yang di-merge, perbarui kode di laptop masing-masing:

    git checkout main
    git pull
    git checkout orang-2
    git merge main

Kalau git push ditolak dengan pesan rejected, jalankan git pull dulu, lalu push lagi.

ATURAN KERJA

Edit hanya file bagian sendiri. Di baris kedua tiap file ada komentar Penanggung jawab.

Butuh fungsi baru di fungsi.php? Minta ke Rifky.

Jangan langsung push ke main. Selalu lewat branch sendiri dan pull request.