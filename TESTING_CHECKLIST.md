# 🎯 Checklist Testing - Aplikasi Buku Tamu

Gunakan checklist ini untuk memastikan semua fitur berfungsi dengan baik sebelum deployment.

---

## ✅ Pre-Testing Setup

- [ ] XAMPP/WAMP/MAMP sudah installed dan running
- [ ] Apache server running
- [ ] MySQL/MariaDB server running
- [ ] Database `buku_tamu` sudah dibuat
- [ ] Tabel `guestbook_entries` sudah di-import
- [ ] File `application/config/database.php` sudah dikonfigurasi
- [ ] File `application/config/autoload.php` sudah dikonfigurasi
- [ ] File `application/config/config.php` base_url sudah di-set
- [ ] Browser sudah dibuka

---

## 🌐 Testing URL Access

### Public Pages

- [ ] URL `/` atau `/guestbook` bisa diakses
- [ ] URL `/index.php/guestbook` bisa diakses (jika mod_rewrite tidak aktif)
- [ ] Halaman menampilkan form dengan 3 field (Nama, Email, Pesan)
- [ ] Bootstrap CSS ter-load dengan baik (styling tampil)
- [ ] Tidak ada error 404 atau 500

### Admin Pages

- [ ] URL `/admin` bisa diakses
- [ ] URL `/index.php/admin` bisa diakses
- [ ] Halaman menampilkan tabel (kosong atau ada data)
- [ ] Form filter tanggal tampil
- [ ] Tombol "Export CSV" tampil
- [ ] Tidak ada error

---

## 📝 Testing Form Submission (Public)

### Scenario 1: Submit dengan Data Valid

**Steps**:
1. Buka `/guestbook`
2. Isi field Nama: `Test User`
3. Isi field Email: `test@example.com`
4. Isi field Pesan: `Ini adalah pesan test`
5. Klik tombol "Kirim Pesan"

**Expected Result**:
- [ ] Form ter-submit tanpa error
- [ ] Redirect kembali ke `/guestbook`
- [ ] Muncul alert hijau dengan pesan sukses
- [ ] Form kosong kembali (field ter-clear)
- [ ] Data tersimpan di database (cek via phpMyAdmin)

### Scenario 2: Submit Tanpa Nama (Required Field)

**Steps**:
1. Buka `/guestbook`
2. Kosongkan field Nama
3. Isi Email dan Pesan
4. Klik "Kirim Pesan"

**Expected Result**:
- [ ] Form tidak ter-submit
- [ ] Halaman tidak redirect
- [ ] Muncul pesan error di bawah field Nama: "Nama harus diisi"
- [ ] Field Nama memiliki border merah (class `is-invalid`)
- [ ] Email dan Pesan tetap ter-preserve (tidak hilang)

### Scenario 3: Submit Tanpa Pesan (Required Field)

**Steps**:
1. Buka `/guestbook`
2. Isi Nama
3. Kosongkan Pesan
4. Klik "Kirim Pesan"

**Expected Result**:
- [ ] Form tidak ter-submit
- [ ] Muncul pesan error: "Pesan harus diisi"
- [ ] Field Pesan border merah

### Scenario 4: Submit dengan Email Invalid

**Steps**:
1. Isi Nama: `Test User`
2. Isi Email: `bukan-email` (format salah)
3. Isi Pesan: `Test`
4. Klik "Kirim Pesan"

**Expected Result**:
- [ ] Form tidak ter-submit
- [ ] Muncul pesan error: "Format email tidak valid"
- [ ] Field Email border merah

### Scenario 5: Submit Tanpa Email (Opsional)

**Steps**:
1. Isi Nama: `Test User`
2. Kosongkan Email
3. Isi Pesan: `Test`
4. Klik "Kirim Pesan"

**Expected Result**:
- [ ] Form ter-submit berhasil
- [ ] Data tersimpan dengan email = NULL
- [ ] Alert sukses muncul

### Scenario 6: Submit dengan Nama Panjang (>200 karakter)

**Steps**:
1. Isi Nama dengan 201 karakter
2. Isi Email dan Pesan
3. Klik "Kirim Pesan"

**Expected Result**:
- [ ] Form tidak ter-submit
- [ ] Muncul error: "Nama maksimal 200 karakter"

### Scenario 7: Submit dengan Special Characters

**Steps**:
1. Isi Nama: `O'Brien <script>alert("XSS")</script>`
2. Isi Email: `test@example.com`
3. Isi Pesan: `Test "quote" & ampersand`
4. Klik "Kirim Pesan"

**Expected Result**:
- [ ] Form ter-submit berhasil
- [ ] Data tersimpan dengan special characters utuh
- [ ] Saat ditampilkan di admin, special characters di-escape (tidak execute sebagai HTML/JS)

### Scenario 8: Submit dengan Emoji

**Steps**:
1. Isi Nama: `User 😊`
2. Isi Pesan: `Test emoji 🎉✨`
3. Klik "Kirim Pesan"

**Expected Result**:
- [ ] Form ter-submit berhasil
- [ ] Emoji tersimpan di database
- [ ] Emoji tampil dengan benar di halaman admin

---

## 🔐 Testing Admin Page

### Scenario 9: Lihat Daftar Pesan (Tanpa Filter)

**Steps**:
1. Submit beberapa pesan dari form publik (minimal 3)
2. Buka `/admin`

**Expected Result**:
- [ ] Semua pesan tampil di tabel
- [ ] Urutan dari terbaru ke terlama (DESC by created_at)
- [ ] Semua kolom tampil: ID, Nama, Email, Pesan, Tanggal
- [ ] Email yang tidak diisi tampil sebagai "-"
- [ ] Email yang diisi tampil sebagai mailto link (clickable)
- [ ] Tanggal tampil dalam format DD/MM/YYYY HH:MM
- [ ] Relative time tampil ("Hari ini", "Kemarin", "X hari yang lalu")
- [ ] Counter "Total Pesan" tampil dengan angka yang benar

### Scenario 10: Filter Berdasarkan Tanggal

**Steps**:
1. Pastikan ada data dengan tanggal berbeda-beda
2. Buka `/admin`
3. Isi "Dari Tanggal": `2025-11-01`
4. Isi "Sampai Tanggal": `2025-11-30`
5. Klik "Filter"

**Expected Result**:
- [ ] URL berubah menjadi `/admin?start_date=2025-11-01&end_date=2025-11-30`
- [ ] Hanya pesan dalam rentang November 2025 yang tampil
- [ ] Pesan di luar rentang tidak tampil
- [ ] Form filter tetap ter-isi dengan tanggal yang di-submit
- [ ] Counter "Total Pesan" update sesuai hasil filter

### Scenario 11: Reset Filter

**Steps**:
1. Setelah melakukan filter (URL ada parameter)
2. Klik tombol "Reset Filter"

**Expected Result**:
- [ ] URL berubah kembali menjadi `/admin` (tanpa parameter)
- [ ] Semua pesan tampil kembali (tidak ter-filter)
- [ ] Form filter ter-clear (input kosong)

### Scenario 12: Filter dengan Tanggal Tidak Ada Data

**Steps**:
1. Isi filter dengan tanggal yang pasti tidak ada data
2. Contoh: `2020-01-01` sampai `2020-12-31`
3. Klik "Filter"

**Expected Result**:
- [ ] Tabel tampil empty state
- [ ] Muncul pesan: "Belum ada pesan tamu"
- [ ] Counter "Total Pesan: 0"
- [ ] Tidak ada error

---

## 📥 Testing Export CSV

### Scenario 13: Export Semua Data (Tanpa Filter)

**Steps**:
1. Buka `/admin`
2. Klik tombol "Export CSV"

**Expected Result**:
- [ ] Browser otomatis download file CSV
- [ ] Nama file format: `guestbook_export_YYYYMMDD_HHMMSS.csv`
- [ ] File bisa dibuka dengan Excel/LibreOffice
- [ ] Header row: `ID, Nama, Email, Pesan, Tanggal Dibuat`
- [ ] Semua data dari database ada di CSV
- [ ] Data dalam CSV sama dengan yang tampil di halaman admin

### Scenario 14: Export dengan Filter Tanggal

**Steps**:
1. Buka `/admin`
2. Set filter tanggal (misal November 2025)
3. Klik "Filter"
4. Klik tombol "Export CSV"

**Expected Result**:
- [ ] File CSV ter-download
- [ ] Hanya data dalam rentang tanggal filter yang ter-export
- [ ] Jumlah baris di CSV = jumlah data yang tampil di tabel (setelah filter)

### Scenario 15: Export Data Kosong

**Steps**:
1. Filter dengan tanggal yang tidak ada data
2. Klik "Export CSV"

**Expected Result**:
- [ ] File CSV tetap ter-download
- [ ] File hanya berisi header row (tanpa data row)
- [ ] File tidak error/corrupt

---

## 🔒 Testing Security

### Scenario 16: XSS Prevention

**Steps**:
1. Submit form dengan Nama: `<script>alert("XSS")</script>`
2. Buka halaman admin
3. Lihat data di tabel

**Expected Result**:
- [ ] Script tidak ter-execute
- [ ] Di tabel tampil sebagai text biasa: `<script>alert("XSS")</script>`
- [ ] Tidak muncul alert popup

### Scenario 17: SQL Injection Prevention

**Steps**:
1. Submit form dengan Nama: `'; DROP TABLE guestbook_entries; --`
2. Submit berhasil

**Expected Result**:
- [ ] Data tersimpan sebagai string biasa
- [ ] Tabel tidak ter-drop
- [ ] Database tetap aman

### Scenario 18: Direct URL Access (Admin)

**Steps**:
1. Akses URL `/admin` tanpa login

**Expected Result**:
- [ ] Halaman bisa diakses (karena memang tidak ada autentikasi sesuai requirement)
- [ ] Jika sudah ditambahkan autentikasi: redirect ke login page

---

## 📱 Testing Responsive Design

### Scenario 19: Mobile View (< 768px)

**Steps**:
1. Buka `/guestbook` di browser
2. Resize window ke lebar 375px (iPhone size) atau gunakan DevTools mobile mode

**Expected Result**:
- [ ] Layout tidak berantakan
- [ ] Form input full width dan mudah diisi
- [ ] Tombol submit terlihat jelas
- [ ] Text tidak terpotong
- [ ] Semua elemen bisa di-scroll

### Scenario 20: Mobile View Admin

**Steps**:
1. Buka `/admin` di mobile view

**Expected Result**:
- [ ] Tabel responsive (bisa di-scroll horizontal)
- [ ] Form filter tetap usable
- [ ] Tombol-tombol tidak overlap
- [ ] Text dalam tabel tidak terlalu kecil

---

## 🌐 Testing Browser Compatibility

### Scenario 21: Chrome/Edge

- [ ] Semua fitur berfungsi normal
- [ ] Date picker HTML5 bekerja
- [ ] CSS tampil dengan benar

### Scenario 22: Firefox

- [ ] Semua fitur berfungsi normal
- [ ] Date picker tampil
- [ ] Tidak ada console error

### Scenario 23: Safari (Mac/iOS)

- [ ] Semua fitur berfungsi
- [ ] Date picker compatible
- [ ] Form submission work

---

## 💾 Testing Database

### Scenario 24: Data Persistence

**Steps**:
1. Submit 5 pesan berbeda
2. Restart Apache & MySQL
3. Buka halaman admin

**Expected Result**:
- [ ] Semua 5 pesan masih ada
- [ ] Data tidak hilang setelah restart
- [ ] Timestamp tetap correct

### Scenario 25: UTF-8 Support

**Steps**:
1. Cek charset database: `utf8mb4`
2. Submit pesan dengan emoji dan special unicode
3. Cek data di phpMyAdmin

**Expected Result**:
- [ ] Emoji tersimpan dengan benar di database
- [ ] Tidak ada character corruption
- [ ] Tampil dengan benar di semua interface

---

## ⚡ Testing Performance

### Scenario 26: Large Dataset

**Steps**:
1. Insert 1000 entries ke database (bisa via script)
2. Buka halaman admin

**Expected Result**:
- [ ] Halaman load dalam < 2 detik
- [ ] Tabel tampil tanpa lag
- [ ] Filter masih bekerja dengan cepat

### Scenario 27: Export Large CSV

**Steps**:
1. Dengan 1000+ entries
2. Export ke CSV

**Expected Result**:
- [ ] File ter-download tanpa timeout
- [ ] File size reasonable
- [ ] Bisa dibuka tanpa aplikasi hang

---

## 📊 Final Checklist

### Functionality
- [ ] Form submission bekerja
- [ ] Validation bekerja
- [ ] Data tersimpan ke database
- [ ] Admin list menampilkan data
- [ ] Filter tanggal bekerja
- [ ] Export CSV bekerja

### Security
- [ ] XSS protected
- [ ] SQL injection protected
- [ ] Input validated
- [ ] Output escaped

### UX
- [ ] Flash messages tampil
- [ ] Error messages clear
- [ ] Form values preserved saat error
- [ ] Responsive di mobile

### Code Quality
- [ ] Tidak ada PHP error
- [ ] Tidak ada database error
- [ ] Tidak ada JavaScript error di console
- [ ] Kode ter-dokumentasi dengan baik

---

## 🐛 Bug Tracking

Jika menemukan bug saat testing, catat di sini:

| No | Scenario | Bug Description | Severity | Status |
|----|----------|-----------------|----------|--------|
| 1  |          |                 |          |        |
| 2  |          |                 |          |        |
| 3  |          |                 |          |        |

**Severity**:
- Critical: Aplikasi tidak bisa digunakan
- High: Fitur utama tidak berfungsi
- Medium: Fitur opsional tidak berfungsi
- Low: UI/UX issue minor

**Status**:
- Open: Belum diperbaiki
- In Progress: Sedang diperbaiki
- Fixed: Sudah diperbaiki
- Wontfix: Tidak akan diperbaiki

---

## ✅ Sign-off

**Tested by**: _______________  
**Date**: _______________  
**Environment**: 
- [ ] Local (XAMPP)
- [ ] Staging
- [ ] Production

**Overall Status**:
- [ ] ✅ Pass - Ready for deployment
- [ ] ⚠️ Pass with minor issues
- [ ] ❌ Fail - Need fixes

**Notes**:
```
Tulis catatan testing di sini...
```

---

**Happy Testing! 🎉**
