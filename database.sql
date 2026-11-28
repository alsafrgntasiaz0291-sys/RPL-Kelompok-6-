CREATE DATABASE IF NOT EXISTS kas_kelas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kas_kelas;

CREATE TABLE IF NOT EXISTS users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  role ENUM('Admin','Bendahara','Siswa') NOT NULL DEFAULT 'Bendahara'
);

CREATE TABLE IF NOT EXISTS siswa (
  id_siswa INT AUTO_INCREMENT PRIMARY KEY,
  nis VARCHAR(30) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  kelas VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS pembayaran (
  id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
  id_siswa INT NOT NULL,
  tanggal DATE NOT NULL,
  nominal DECIMAL(12,2) NOT NULL,
  keterangan VARCHAR(255),
  CONSTRAINT fk_pembayaran_siswa FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS pengeluaran (
  id_pengeluaran INT AUTO_INCREMENT PRIMARY KEY,
  tanggal DATE NOT NULL,
  keterangan VARCHAR(255) NOT NULL,
  nominal DECIMAL(12,2) NOT NULL
);

-- Password default admin123 (sudah dalam bentuk hash)
INSERT IGNORE INTO users (username,password,nama,role) VALUES
('admin','$2y$12$yM9vprbKSDUdEf4M7Qk5Aeo7lKG4z/n.ppIXtj3t3EU1wm4koqWHq','Bendahara','Bendahara');

INSERT IGNORE INTO siswa (nis,nama,kelas) VALUES
('2024001','Andi Firmansyah','XI RPL 1'),
('2024002','Muti Aisyah','XI RPL 1'),
('2024003','Budi Santoso','XI RPL 1'),
('2024004','Dewi Lestari','XI RPL 1');
