-- ============================================================
-- SAMPLE DATA untuk Testing
-- ============================================================
-- File ini berisi data contoh untuk mengisi tabel buku tamu
-- Gunakan untuk testing aplikasi
-- ============================================================

-- Pastikan tabel sudah dibuat terlebih dahulu
-- Jalankan file create_table.sql sebelum file ini

USE buku_tamu;

-- ============================================================
-- Insert sample data (10 entries)
-- ============================================================

INSERT INTO `guestbook_entries` (`name`, `email`, `message`, `created_at`) VALUES
('Budi Santoso', 'budi@example.com', 'Terima kasih atas layanan yang sangat baik! Saya sangat puas dengan pelayanan yang diberikan.', '2025-11-20 10:30:00'),
('Siti Nurhaliza', 'siti@example.com', 'Tempatnya bagus dan nyaman. Pelayanannya ramah. Recommended!', '2025-11-21 14:15:00'),
('Ahmad Dhani', NULL, 'Mantap! Akan kembali lagi. 👍', '2025-11-22 09:45:00'),
('Rina Wijaya', 'rina.wijaya@example.com', 'Sangat memuaskan. Terima kasih telah memberikan pengalaman yang menyenangkan.', '2025-11-23 16:20:00'),
('Dedi Suryadi', 'dedi@example.com', 'Pelayanan cepat dan profesional. Keep up the good work!', '2025-11-24 11:00:00'),
('Maya Sari', 'maya@example.com', 'Tempat yang sempurna untuk keluarga. Anak-anak sangat senang!', '2025-11-25 13:30:00'),
('Rudi Hermawan', NULL, 'Harga terjangkau, kualitas oke. Puas!', '2025-11-25 15:45:00'),
('Ani Lestari', 'ani.lestari@example.com', 'Pertama kali ke sini dan langsung jatuh cinta. Terima kasih!', '2025-11-26 10:00:00'),
('Bambang Prasetyo', 'bambang@example.com', 'Suasana tenang dan nyaman. Cocok untuk bekerja sambil santai.', '2025-11-26 14:30:00'),
('Dewi Purnama', 'dewi@example.com', 'Amazing experience! Pasti akan kembali lagi dengan teman-teman. 🎉', '2025-11-27 09:00:00');

-- ============================================================
-- Insert additional data untuk testing filter tanggal
-- ============================================================

INSERT INTO `guestbook_entries` (`name`, `email`, `message`, `created_at`) VALUES
('Test User 1', 'test1@example.com', 'Pesan dari bulan Januari', '2025-01-15 10:00:00'),
('Test User 2', 'test2@example.com', 'Pesan dari bulan Februari', '2025-02-15 10:00:00'),
('Test User 3', 'test3@example.com', 'Pesan dari bulan Maret', '2025-03-15 10:00:00'),
('Test User 4', NULL, 'Pesan tanpa email', '2025-04-15 10:00:00'),
('Test User 5', 'test5@example.com', 'Pesan dengan emoji 😊🎉✨', '2025-05-15 10:00:00');

-- ============================================================
-- Insert data dengan special characters
-- ============================================================

INSERT INTO `guestbook_entries` (`name`, `email`, `message`, `created_at`) VALUES
('O\'Brien', 'obrien@example.com', 'Testing single quote: it\'s working!', NOW()),
('Test "Quote"', 'quote@example.com', 'Testing double quote: "Hello World"', NOW()),
('Test & Ampersand', 'amp@example.com', 'Testing HTML entities: <script>alert("XSS")</script>', NOW()),
('Test Multiline', 'multiline@example.com', 'Testing multiline message:
Line 1
Line 2
Line 3

End of message', NOW());

-- ============================================================
-- Verifikasi data
-- ============================================================

-- Count total entries
SELECT COUNT(*) AS total_entries FROM guestbook_entries;

-- Show latest 5 entries
SELECT * FROM guestbook_entries ORDER BY created_at DESC LIMIT 5;

-- Show entries by date range (November 2025)
SELECT * FROM guestbook_entries 
WHERE created_at >= '2025-11-01 00:00:00' 
AND created_at <= '2025-11-30 23:59:59'
ORDER BY created_at DESC;

-- ============================================================
-- Cleanup (hapus semua sample data)
-- ============================================================
-- Uncomment baris di bawah untuk menghapus semua data sample

-- TRUNCATE TABLE guestbook_entries;

-- Atau hapus berdasarkan kriteria tertentu:
-- DELETE FROM guestbook_entries WHERE email LIKE '%@example.com';

-- ============================================================
-- Catatan:
-- 1. Data sample ini menggunakan email @example.com
-- 2. Tanggal dibuat bervariasi untuk testing filter
-- 3. Beberapa entry tidak memiliki email (NULL) untuk testing
-- 4. Ada entry dengan emoji untuk testing UTF-8
-- 5. Ada entry dengan special characters untuk testing escaping
-- ============================================================
