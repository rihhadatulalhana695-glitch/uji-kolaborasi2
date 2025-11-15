-- Query SQL untuk membuat database dan table absensi guru

-- Membuat database jika belum ada
CREATE DATABASE IF NOT EXISTS absensi_guru;

-- Menggunakan database
USE absensi_guru;

-- Membuat table absensi
CREATE TABLE IF NOT EXISTS absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_guru VARCHAR(255) NOT NULL,
    status_absen VARCHAR(50) NOT NULL,
    tanggal DATE NOT NULL
);

-- Membuat table users untuk login
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Insert user default (password: admin)
INSERT IGNORE INTO users (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password is 'password'

-- Contoh insert data (opsional)
-- INSERT INTO absensi (nama_guru, status_absen) VALUES ('Guru A', 'Hadir');
-- INSERT INTO absensi (nama_guru, status_absen) VALUES ('Guru B', 'Sakit');
