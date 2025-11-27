# 📚 Dokumentasi Aplikasi Buku Tamu

Selamat datang di dokumentasi aplikasi Buku Tamu berbasis CodeIgniter 3!

---

## 🚀 Quick Links

### Untuk Memulai
- 📖 **[README.md](README.md)** - Dokumentasi utama dan panduan lengkap
- ⚡ **[PANDUAN_INSTALASI_CEPAT.md](PANDUAN_INSTALASI_CEPAT.md)** - Instalasi dalam 5 menit

### Dokumentasi Teknis
- 📋 **[FITUR.md](FITUR.md)** - Daftar lengkap fitur dan implementasi
- 🗂️ **[STRUKTUR_KODE.md](STRUKTUR_KODE.md)** - Penjelasan struktur kode

### File Konfigurasi
- ⚙️ **[config_contoh/database.php](config_contoh/database.php)** - Contoh konfigurasi database
- ⚙️ **[config_contoh/autoload.php](config_contoh/autoload.php)** - Contoh konfigurasi autoload
- ⚙️ **[config_contoh/routes.php](config_contoh/routes.php)** - Contoh konfigurasi routes
- ⚙️ **[config_contoh/.htaccess](config_contoh/.htaccess)** - Konfigurasi Apache rewrite

### Database
- 🗄️ **[sql/create_table.sql](sql/create_table.sql)** - SQL untuk membuat tabel
- 📊 **[sql/sample_data.sql](sql/sample_data.sql)** - Data contoh untuk testing

---

## 📂 Struktur Folder

```
tamu/
│
├── application/                 # Folder aplikasi CodeIgniter
│   ├── controllers/            # Controllers
│   │   ├── Guestbook.php      # Controller form publik
│   │   └── Admin.php          # Controller admin
│   │
│   ├── models/                # Models
│   │   └── Guest_model.php    # Model untuk database
│   │
│   └── views/                 # Views (tampilan)
│       ├── guest_form.php     # Form buku tamu (publik)
│       └── admin_list.php     # Daftar pesan (admin)
│
├── sql/                        # File SQL
│   ├── create_table.sql       # Buat tabel
│   └── sample_data.sql        # Data contoh
│
├── config_contoh/              # File konfigurasi contoh
│   ├── database.php           # Konfigurasi database
│   ├── autoload.php           # Konfigurasi autoload
│   ├── routes.php             # Konfigurasi routes
│   └── .htaccess              # Apache rewrite rules
│
└── docs/                       # Dokumentasi
    ├── INDEX.md               # File ini
    ├── README.md              # Dokumentasi utama
    ├── PANDUAN_INSTALASI_CEPAT.md
    ├── FITUR.md               # Daftar fitur
    └── STRUKTUR_KODE.md       # Penjelasan struktur kode
```

---

## 🎯 Alur Kerja Aplikasi

### 1. Pengunjung Mengisi Form

```
Pengunjung
    ↓
http://localhost/tamu/guestbook
    ↓
Guestbook::index() - Tampilkan form
    ↓
Pengunjung isi form dan klik "Kirim"
    ↓
Guestbook::submit() - Validasi input
    ↓
Valid? 
    ↓ Ya                    ↓ No
Guest_model::insert_entry()  Tampilkan form dengan error
    ↓
Database menyimpan data
    ↓
Redirect ke form dengan pesan sukses
```

### 2. Admin Melihat Pesan

```
Admin
    ↓
http://localhost/tamu/admin
    ↓
Admin::index() - Ambil filter dari query string
    ↓
Guest_model::get_entries($filter)
    ↓
Database query dengan filter (jika ada)
    ↓
Tampilkan hasil dalam tabel
```

### 3. Admin Export CSV

```
Admin klik tombol "Export CSV"
    ↓
http://localhost/tamu/admin/export_csv?start_date=X&end_date=Y
    ↓
Admin::export_csv() - Ambil filter
    ↓
Guest_model::export_csv($filter)
    ↓
Generate CSV di memory
    ↓
Set header HTTP untuk download
    ↓
Browser download file CSV
```

---

## 💻 Teknologi yang Digunakan

### Backend
- **PHP 7.2+** - Bahasa pemrograman server-side
- **CodeIgniter 3.1.x** - PHP MVC framework
- **MySQL 5.6+ / MariaDB 10.1+** - Database relasional

### Frontend
- **HTML5** - Struktur halaman
- **CSS3** - Styling
- **Bootstrap 4.6.2** - UI framework (responsive)
- **JavaScript** - Interaksi (minimal, hanya untuk Bootstrap components)

### Development Tools
- **XAMPP / WAMP / MAMP** - Local development environment
- **phpMyAdmin** - Database management
- **VS Code / PhpStorm** - Code editor / IDE

---

## 🔍 Flow Chart

### Validasi Form

```
User submit form
    ↓
Validasi nama (required, max 200)
    ↓ Pass
Validasi email (valid_email, max 200)
    ↓ Pass
Validasi pesan (required)
    ↓ Pass
XSS clean semua input
    ↓
Simpan ke database
    ↓
Set flashdata "success"
    ↓
Redirect ke form
```

### Filter Tanggal

```
User set start_date dan end_date
    ↓
Submit form filter
    ↓
Admin::index() terima GET parameter
    ↓
Guest_model::get_entries([
    'start_date' => '2025-01-01',
    'end_date' => '2025-12-31'
])
    ↓
WHERE created_at >= '2025-01-01 00:00:00'
AND created_at <= '2025-12-31 23:59:59'
    ↓
Return filtered results
```

---

## 🗺️ URL Routes

| URL | Controller | Method | Akses | Deskripsi |
|-----|------------|--------|-------|-----------|
| `/` | Guestbook | index | Public | Homepage (redirect ke guestbook) |
| `/guestbook` | Guestbook | index | Public | Form buku tamu |
| `/guestbook/submit` | Guestbook | submit | Public | Submit form (POST) |
| `/admin` | Admin | index | Public* | Daftar pesan |
| `/admin?start_date=X&end_date=Y` | Admin | index | Public* | Daftar pesan dengan filter |
| `/admin/export_csv` | Admin | export_csv | Public* | Download CSV |
| `/admin/export_csv?start_date=X&end_date=Y` | Admin | export_csv | Public* | Download CSV dengan filter |

**Public*** = Tidak ada autentikasi (sesuai requirement). Untuk production, sebaiknya tambahkan autentikasi.

---

## 🎓 Konsep CodeIgniter yang Digunakan

### 1. MVC (Model-View-Controller)

- **Model** (`Guest_model.php`): Berinteraksi dengan database
- **View** (`guest_form.php`, `admin_list.php`): Menampilkan UI
- **Controller** (`Guestbook.php`, `Admin.php`): Logic dan flow control

### 2. Active Record (Query Builder)

```php
// Insert
$this->db->insert('table', $data);

// Select dengan kondisi
$this->db->where('created_at >=', $date);
$this->db->get('table');
```

### 3. Form Validation

```php
$this->form_validation->set_rules('name', 'Nama', 'required|max_length[200]');
if ($this->form_validation->run()) {
    // Valid
} else {
    // Invalid - tampilkan error
}
```

### 4. Helpers

- **URL Helper**: `site_url()`, `base_url()`, `redirect()`
- **Form Helper**: `form_open()`, `form_close()`, `form_error()`

### 5. Libraries

- **Session**: Untuk flashdata (pesan sukses/error)
- **Form Validation**: Untuk validasi input

---

## 🔐 Keamanan

### Fitur Keamanan yang Sudah Diterapkan

1. ✅ **XSS Protection** - Input di-clean, output di-escape
2. ✅ **SQL Injection Protection** - Menggunakan Active Record
3. ✅ **Input Validation** - Server-side validation
4. ✅ **Output Escaping** - `html_escape()`, `nl2br()`

### Fitur Keamanan yang Bisa Ditambahkan

1. ⬜ **CSRF Protection** - Enable di `config.php`
2. ⬜ **Admin Authentication** - Login system
3. ⬜ **Rate Limiting** - Batasi submit per IP
4. ⬜ **CAPTCHA** - Mencegah spam
5. ⬜ **HTTPS** - Enkripsi komunikasi

---

## 📖 Cara Membaca Dokumentasi

### Untuk Pemula

1. Mulai dari **[PANDUAN_INSTALASI_CEPAT.md](PANDUAN_INSTALASI_CEPAT.md)**
2. Ikuti step-by-step sampai aplikasi jalan
3. Baca **[README.md](README.md)** untuk memahami lebih dalam

### Untuk Developer

1. Baca **[FITUR.md](FITUR.md)** untuk overview fitur
2. Baca **[STRUKTUR_KODE.md](STRUKTUR_KODE.md)** untuk memahami arsitektur
3. Lihat komentar di dalam source code untuk detail implementasi

### Untuk Troubleshooting

1. Cek bagian **Troubleshooting** di **[README.md](README.md)**
2. Cek bagian **Troubleshooting** di **[PANDUAN_INSTALASI_CEPAT.md](PANDUAN_INSTALASI_CEPAT.md)**
3. Lihat error log di `application/logs/`

---

## 🆘 Bantuan

Jika mengalami kesulitan:

1. 📖 Baca dokumentasi lengkap di README.md
2. 🔍 Cek bagian Troubleshooting
3. 💬 Baca komentar di source code
4. 🌐 Kunjungi forum CodeIgniter Indonesia
5. 📚 Baca dokumentasi resmi CI3: https://codeigniter.com/userguide3/

---

## 📝 Kontribusi

Ingin berkontribusi? Silakan:

1. Fork repository
2. Buat branch fitur baru
3. Commit perubahan
4. Push dan buat Pull Request

---

## 📜 Lisensi

Aplikasi ini bebas digunakan untuk keperluan pembelajaran dan komersial.

---

## 🙏 Terima Kasih

Terima kasih telah menggunakan Aplikasi Buku Tamu!

Jika ada pertanyaan atau saran, jangan ragu untuk menghubungi developer.

---

**Dibuat dengan ❤️ menggunakan CodeIgniter 3**

**Terakhir diupdate**: 27 November 2025
