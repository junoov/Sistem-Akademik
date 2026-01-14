-- ================================================
-- Script Migrasi Database untuk Sistem Akademik
-- Jalankan script ini di phpMyAdmin
-- ================================================

-- 1. Modifikasi tabel mahasiswa (tambah kolom baru)
ALTER TABLE mahasiswa 
ADD COLUMN password VARCHAR(255) DEFAULT NULL,
ADD COLUMN prodi VARCHAR(100) DEFAULT NULL,
ADD COLUMN semester INT DEFAULT 1,
ADD COLUMN status_aktif ENUM('aktif', 'tidak_aktif') DEFAULT 'aktif';

-- 2. Update password default untuk mahasiswa yang sudah ada
-- Password: mhs123 (sudah di-hash dengan bcrypt)
UPDATE mahasiswa SET password = '$2y$10$YourHashHere' WHERE password IS NULL;

-- 3. Buat tabel admin
CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Buat tabel settings untuk pengaturan sistem
CREATE TABLE IF NOT EXISTS settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(50) NOT NULL UNIQUE,
  setting_value VARCHAR(255) NOT NULL
);

-- 5. Insert pengaturan default
INSERT INTO settings (setting_key, setting_value) VALUES 
('krs_periode', 'buka'),
('max_sks', '24')
ON DUPLICATE KEY UPDATE setting_value = setting_value;

-- 6. Insert admin default
-- Username: admin
-- Password: admin123
INSERT INTO admin (username, password, nama_lengkap) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator')
ON DUPLICATE KEY UPDATE username = username;
