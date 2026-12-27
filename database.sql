CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    kategori_id INT NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'draft',
    tag VARCHAR(100) NOT NULL DEFAULT '',
    isi TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_artikel_kategori FOREIGN KEY (kategori_id)
        REFERENCES kategori(id) ON DELETE SET NULL
);

INSERT IGNORE INTO users (nama, email) VALUES ('Fernando Dermawan', 'fernando@example.com');
INSERT IGNORE INTO kategori (nama) VALUES ('Pemrograman'), ('Database'), ('Umum');
INSERT INTO artikel (judul, kategori_id, status, tag, isi)
SELECT 'Belajar PHP OOP', id, 'publish', 'PHP,OOP', 'Class adalah cetak biru dari object.'
FROM kategori WHERE nama = 'Pemrograman' LIMIT 1;
