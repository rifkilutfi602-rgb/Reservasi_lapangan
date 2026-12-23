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

INSERT INTO lapangan (nama_lapangan, harga_per_jam) VALUES
('Mini Soccer 1', 200000),
('Mini Soccer 2', 180000),
('Mini Soccer 3', 150000);
