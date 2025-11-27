-- ============================================================
-- SQL untuk membuat tabel buku tamu (MySQL/MariaDB)
-- ============================================================
-- Nama Database: sesuaikan dengan database Anda
-- Charset: utf8mb4 untuk mendukung karakter Unicode lengkap
-- ============================================================

CREATE TABLE `guestbook_entries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unik untuk setiap entri buku tamu',
  `name` VARCHAR(200) NOT NULL COMMENT 'Nama pengunjung (wajib diisi)',
  `email` VARCHAR(200) DEFAULT NULL COMMENT 'Email pengunjung (opsional)',
  `message` TEXT NOT NULL COMMENT 'Pesan dari pengunjung (wajib diisi)',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Tanggal dan waktu entri dibuat',
  PRIMARY KEY (`id`),
  INDEX `idx_created_at` (`created_at`) COMMENT 'Index untuk mempercepat pencarian berdasarkan tanggal'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel untuk menyimpan data buku tamu';

-- ============================================================
-- Catatan:
-- - Pastikan database sudah dibuat sebelum menjalankan script ini
-- - Gunakan perintah: CREATE DATABASE nama_database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- - Import file ini dengan: mysql -u username -p nama_database < create_table.sql
-- ============================================================
