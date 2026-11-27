USE db_pengaduan_fasilitas;

-- 1) Username tidak lagi wajib (pendaftaran memakai nama lengkap, email, password, role).
-- (hanya dijalankan jika kolom username masih ada; jika sudah dihapus, dilewati)
SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
               WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'username') > 0,
  'ALTER TABLE users MODIFY username VARCHAR(50) NULL', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 2) Kolom email (users)
SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
               WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'email') = 0,
  'ALTER TABLE users ADD COLUMN email VARCHAR(150) NULL', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 3) Kolom jenis pengguna (Mahasiswa/Dosen untuk Pelapor; NULL untuk Admin)
SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
               WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'user_type') = 0,
  'ALTER TABLE users ADD COLUMN user_type ENUM(''Mahasiswa'',''Dosen'') NULL', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 4) Kolom lokasi yang dipilih pelapor (gedung, lantai, ruangan)
SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
               WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'complaints' AND COLUMN_NAME = 'reported_location') = 0,
  'ALTER TABLE complaints ADD COLUMN reported_location VARCHAR(255) NULL', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 5) Email harus unik (data lama yang NULL tetap diperbolehkan)
SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
               WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users'
                 AND COLUMN_NAME = 'email' AND NON_UNIQUE = 0) = 0,
  'CREATE UNIQUE INDEX uq_users_email ON users (email)', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 6) Akun pelapor lama diberi jenis pengguna default
UPDATE users SET user_type = 'Mahasiswa' WHERE user_type IS NULL AND role = 'Pelapor';

-- 6b) Akun contoh bawaan dump belum punya email, padahal login memakai email.
--     Hanya mengisi yang masih kosong. Ganti/hapus baris ini bila tidak diperlukan.
SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
               WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'username') > 0,
  'UPDATE users SET email = CONCAT(username, ''@sigap.local'') WHERE email IS NULL AND username IN (''admin'', ''mahasiswa'')',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 7) Pastikan tabel foto dan riwayat tindak lanjut tersedia
CREATE TABLE IF NOT EXISTS complaint_photos (
  photo_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  complaint_id INT NOT NULL,
  photo_path VARCHAR(255) NOT NULL,
  uploaded_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  KEY (complaint_id),
  CONSTRAINT fk_sigap_photo_complaint FOREIGN KEY (complaint_id) REFERENCES complaints(complaint_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS complaint_updates (
  update_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  complaint_id INT NOT NULL,
  admin_id INT NOT NULL,
  status ENUM('Menunggu Verifikasi','Diproses','Selesai') NOT NULL,
  follow_up_note TEXT NULL,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  KEY (complaint_id), KEY (admin_id),
  CONSTRAINT fk_sigap_update_complaint FOREIGN KEY (complaint_id) REFERENCES complaints(complaint_id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_sigap_update_admin FOREIGN KEY (admin_id) REFERENCES users(user_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SELECT 'Migrasi database selesai. Refresh website.' AS hasil;
