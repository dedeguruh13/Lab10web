-- Database Praktikum 10: PHP OOP dan Framework Modular
CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

-- Tabel users (bagian 5.3, Latihan 3, bagian 6)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

-- Tabel kategori (Pengayaan D)
CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT
);

-- Tabel artikel (Tugas integrasi CRUD & Pengayaan B/C)
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori_id INT NULL,
    status ENUM('draft', 'publish') NOT NULL DEFAULT 'draft',
    tag VARCHAR(255) DEFAULT '',
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

-- Data contoh
INSERT INTO users (nama, email) VALUES
('Guruh Khaerullah', 'guruh@example.com'),
('Andi Pratama', 'andi@example.com');

INSERT INTO kategori (nama, deskripsi) VALUES
('Teknologi', 'Artikel seputar teknologi dan pemrograman'),
('Bisnis', 'Artikel seputar bisnis dan kewirausahaan');

INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES
('Belajar PHP OOP', 1, 'publish', 'PHP,OOP', 'Pengenalan class, object, property, dan method pada PHP.'),
('Tips Memulai Usaha', 2, 'draft', 'Bisnis', 'Langkah-langkah awal memulai usaha kecil.');
