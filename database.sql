CREATE DATABASE uaspwdsms3;
USE uaspwdsms3;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

CREATE TABLE lapangan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lapangan VARCHAR(60) NOT NULL UNIQUE,
    harga_per_jam INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Tersedia'
);

CREATE TABLE reservasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lapangan_id INT NOT NULL,
    nama_pemesan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(13) NOT NULL,
    tanggal DATE NOT NULL,
    jam_mulai INT NOT NULL,
    durasi INT NOT NULL,
    total_biaya INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Dipesan',
    FOREIGN KEY (lapangan_id) REFERENCES lapangan(id)
);

CREATE TABLE transaksi (
id INT NOT NULL AUTO_INCREMENT,
user_id INT NOT NULL,
nama_pemesan VARCHAR(100) NOT NULL,
no_hp VARCHAR(13) NOT NULL,
tanggal DATE NOT NULL,
total_biaya INT NOT NULL DEFAULT 0,
status VARCHAR(20) NOT NULL DEFAULT 'Dipesan',
PRIMARY KEY (id),
KEY user_id (user_id),
FOREIGN KEY (user_id) REFERENCES users (id)
);

CREATE TABLE detail_transaksi (
id INT NOT NULL AUTO_INCREMENT,
transaksi_id INT NOT NULL,
lapangan_id INT NOT NULL,
jam_mulai INT NOT NULL,
durasi INT NOT NULL,
subtotal INT NOT NULL,
PRIMARY KEY (id),
KEY transaksi_id (transaksi_id),
KEY lapangan_id (lapangan_id),
FOREIGN KEY (transaksi_id) REFERENCES transaksi (id) ON DELETE CASCADE,
FOREIGN KEY (lapangan_id) REFERENCES lapangan (id)
);

INSERT INTO lapangan (nama_lapangan, harga_per_jam) VALUES
('Mini Soccer 1', 200000),
('Mini Soccer 2', 180000),
('Mini Soccer 3', 150000);
