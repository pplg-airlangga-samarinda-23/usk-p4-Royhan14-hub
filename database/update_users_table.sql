-- =========================
-- BUAT DATABASE
-- =========================
CREATE DATABASE IF NOT EXISTS perpus_d1;
USE perpus_d1;

-- =========================
-- TABEL USERS
-- =========================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','anggota') DEFAULT 'anggota',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- TABEL BUKU
-- =========================
CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    pengarang VARCHAR(150) NOT NULL,
    penerbit VARCHAR(150),
    tahun INT,
    stok INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- TABEL PEMINJAMAN
-- =========================
CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_peminjam VARCHAR(100) NOT NULL,
    judul_buku VARCHAR(200) NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NULL,
    status ENUM('dipinjam','kembali') DEFAULT 'dipinjam',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- DATA CONTOH
-- =========================

INSERT INTO users (username, password, role) VALUES
('admin', MD5('admin123'), 'admin'),
('royhan', MD5('123'), 'anggota');

INSERT INTO buku (judul, pengarang, penerbit, tahun, stok) VALUES
('Laskar Pelangi', 'Andrea Hirata', 'Bentang', 2005, 5),
('Bumi', 'Tere Liye', 'Gramedia', 2014, 3);
