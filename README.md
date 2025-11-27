# 📖 Aplikasi Buku Tamu - CodeIgniter 3

Aplikasi buku tamu sederhana yang dibangun menggunakan **CodeIgniter 3** (CI3). Pengunjung dapat mengisi form untuk meninggalkan pesan, dan admin dapat melihat semua pesan dengan fitur filter dan export ke CSV.

---

## 🎯 Fitur Utama

### ✅ Fitur Wajib
- **Form Buku Tamu Publik**: Siapa saja dapat mengisi nama, email, dan pesan
- **Halaman Admin**: Menampilkan daftar semua pesan (tanpa autentikasi)
- **Database**: Menyimpan data tamu di tabel MySQL/MariaDB

### 🌟 Fitur Opsional (Sudah Diimplementasi)
- ✓ **Validasi Input**: Menggunakan `form_validation` bawaan CI3
- ✓ **Filter Berdasarkan Tanggal**: Filter pesan berdasarkan rentang tanggal
- ✓ **Export CSV**: Download semua data dalam format CSV

---

## 📁 Struktur File

```
tamu/
├── application/
│   ├── controllers/
│   │   ├── Guestbook.php      # Controller untuk halaman publik
│   │   └── Admin.php           # Controller untuk halaman admin
│   ├── models/
│   │   └── Guest_model.php     # Model untuk akses database
│   └── views/
│       ├── guest_form.php      # View form buku tamu (publik)
│       └── admin_list.php      # View daftar pesan (admin)
├── sql/
│   └── create_table.sql        # SQL untuk membuat tabel database
└── README.md                   # Dokumentasi (file ini)
```

---

## 🚀 Cara Instalasi

### Persyaratan Sistem
- **PHP**: 7.2 atau lebih tinggi
- **MySQL/MariaDB**: 5.6 atau lebih tinggi
- **CodeIgniter 3**: 3.1.x (download dari [codeigniter.com](https://codeigniter.com/userguide3/installation/downloads.html))
- **Web Server**: Apache (dengan mod_rewrite) atau Nginx

### Langkah 1: Persiapan CodeIgniter 3

1. **Download CodeIgniter 3**:
   - Kunjungi: https://codeigniter.com/userguide3/installation/downloads.html
   - Download versi terbaru (misalnya: CodeIgniter-3.1.13.zip)
   - Extract ke folder web server Anda (misalnya: `d:\xampp\htdocs\tamu`)

2. **Struktur folder CodeIgniter setelah extract**:
   ```
   tamu/
   ├── application/
   ├── system/
   ├── user_guide/
   ├── index.php
   └── ...
   ```

### Langkah 2: Copy File Aplikasi

1. Copy folder-folder dari repository ini ke dalam folder CodeIgniter:
   ```powershell
   # Copy controllers
   Copy-Item -Path "d:\gabut\tamu\application\controllers\*" -Destination "d:\xampp\htdocs\tamu\application\controllers\" -Recurse
   
   # Copy models
   Copy-Item -Path "d:\gabut\tamu\application\models\*" -Destination "d:\xampp\htdocs\tamu\application\models\" -Recurse
   
   # Copy views
   Copy-Item -Path "d:\gabut\tamu\application\views\*" -Destination "d:\xampp\htdocs\tamu\application\views\" -Recurse
   ```

   Atau copy manual menggunakan File Explorer.

### Langkah 3: Buat Database dan Import Tabel

1. **Buat database baru**:
   ```sql
   CREATE DATABASE buku_tamu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. **Import tabel dari file SQL**:
   
   **Cara 1: Menggunakan phpMyAdmin**
   - Buka phpMyAdmin
   - Pilih database `buku_tamu`
   - Klik tab "Import"
   - Pilih file `sql/create_table.sql`
   - Klik "Go"

   **Cara 2: Menggunakan command line**
   ```powershell
   # Masuk ke folder MySQL bin
   cd C:\xampp\mysql\bin
   
   # Import SQL
   .\mysql.exe -u root -p buku_tamu < "d:\gabut\tamu\sql\create_table.sql"
   ```

### Langkah 4: Konfigurasi Database

Edit file `application/config/database.php`:

```php
$db['default'] = array(
    'dsn'   => '',
    'hostname' => 'localhost',        // Host database
    'username' => 'root',             // Username MySQL (sesuaikan)
    'password' => '',                 // Password MySQL (sesuaikan)
    'database' => 'buku_tamu',        // Nama database yang sudah dibuat
    'dbdriver' => 'mysqli',
    'dbprefix' => '',
    'pconnect' => FALSE,
    'db_debug' => (ENVIRONMENT !== 'production'),
    'cache_on' => FALSE,
    'cachedir' => '',
    'char_set' => 'utf8mb4',
    'dbcollat' => 'utf8mb4_unicode_ci',
    'swap_pre' => '',
    'encrypt' => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => TRUE
);
```

### Langkah 5: Konfigurasi Autoload

Edit file `application/config/autoload.php`:

```php
// Load library database dan session secara otomatis
$autoload['libraries'] = array('database', 'session');

// Load helper url dan form secara otomatis
$autoload['helper'] = array('url', 'form');
```

### Langkah 6: Konfigurasi Routes (Opsional)

Edit file `application/config/routes.php`:

```php
// Set halaman default menjadi form buku tamu
$route['default_controller'] = 'guestbook';

// Route untuk form dan submit
$route['guestbook'] = 'guestbook/index';
$route['guestbook/submit'] = 'guestbook/submit';

// Route untuk admin
$route['admin'] = 'admin/index';
$route['admin/export_csv'] = 'admin/export_csv';
```

### Langkah 7: Konfigurasi Base URL

Edit file `application/config/config.php`:

```php
// Sesuaikan dengan URL lokal Anda
$config['base_url'] = 'http://localhost/tamu/';

// Atau jika menggunakan virtual host
$config['base_url'] = 'http://tamu.local/';
```

### Langkah 8: Konfigurasi Session

Masih di file `application/config/config.php`:

```php
// Pilih driver session (files atau database)
$config['sess_driver'] = 'files';
$config['sess_save_path'] = APPPATH . 'cache';

// Atau gunakan database driver untuk production
// $config['sess_driver'] = 'database';
// $config['sess_save_path'] = 'ci_sessions';
```

---

## 🎮 Cara Menggunakan

### 1. Akses Aplikasi

Buka browser dan akses:

**Halaman Publik (Form Buku Tamu)**:
```
http://localhost/tamu/
atau
http://localhost/tamu/index.php/guestbook
```

**Halaman Admin (Daftar Pesan)**:
```
http://localhost/tamu/index.php/admin
```

### 2. Mengisi Buku Tamu (Pengunjung)

1. Buka halaman publik
2. Isi form:
   - **Nama** (wajib): Nama lengkap Anda
   - **Email** (opsional): Email Anda
   - **Pesan** (wajib): Pesan atau komentar Anda
3. Klik tombol **"Kirim Pesan"**
4. Jika berhasil, akan muncul notifikasi hijau

### 3. Melihat Pesan (Admin)

1. Buka halaman admin
2. Semua pesan akan ditampilkan dalam tabel
3. Setiap baris menampilkan:
   - ID entri
   - Nama pengunjung
   - Email (jika diisi)
   - Pesan
   - Tanggal dan waktu dibuat

### 4. Filter Berdasarkan Tanggal

1. Di halaman admin, isi form filter:
   - **Dari Tanggal**: Tanggal mulai (contoh: 2025-01-01)
   - **Sampai Tanggal**: Tanggal akhir (contoh: 2025-12-31)
2. Klik tombol **"Filter"**
3. Hanya pesan dalam rentang tanggal tersebut yang ditampilkan

### 5. Export ke CSV

1. Di halaman admin, klik tombol **"Export CSV"**
2. File CSV akan otomatis terdownload dengan nama: `guestbook_export_YYYYMMDD_HHMMSS.csv`
3. Buka file dengan Excel atau aplikasi spreadsheet lainnya

---

## 📊 Struktur Database

### Tabel: `guestbook_entries`

| Kolom        | Tipe Data      | Keterangan                                  |
|--------------|----------------|---------------------------------------------|
| `id`         | INT UNSIGNED   | Primary key, auto increment                 |
| `name`       | VARCHAR(200)   | Nama pengunjung (wajib)                     |
| `email`      | VARCHAR(200)   | Email pengunjung (opsional, bisa NULL)      |
| `message`    | TEXT           | Pesan dari pengunjung (wajib)               |
| `created_at` | DATETIME       | Timestamp otomatis saat data dibuat         |

**Index**:
- Primary key pada kolom `id`
- Index pada kolom `created_at` untuk mempercepat query filter tanggal

---

## 🔒 Keamanan

### ⚠️ Catatan Penting

1. **Tidak Ada Autentikasi Admin**: 
   - Halaman admin TIDAK dilindungi dengan login (sesuai requirement)
   - Siapa saja yang tahu URL admin bisa mengakses
   - **Untuk production**, sebaiknya tambahkan autentikasi (lihat bagian "Peningkatan Keamanan")

2. **Validasi Input**:
   - ✓ Semua input sudah divalidasi menggunakan `form_validation`
   - ✓ XSS filtering diaktifkan dengan parameter `true` di `$this->input->post()`
   - ✓ Output di-escape menggunakan `html_escape()` dan `nl2br()`

3. **SQL Injection**:
   - ✓ Menggunakan Active Record (Query Builder) CI3
   - ✓ Otomatis protected dari SQL injection

### 🛡️ Peningkatan Keamanan (Opsional)

#### A. Tambahkan HTTP Basic Authentication (Cepat)

Tambahkan di constructor `Admin.php`:

```php
public function __construct()
{
    parent::__construct();
    
    // Proteksi dengan HTTP Basic Auth
    $this->load->library('encryption');
    
    if (!isset($_SERVER['PHP_AUTH_USER']) || 
        $_SERVER['PHP_AUTH_USER'] !== 'admin' || 
        $_SERVER['PHP_AUTH_PW'] !== 'password123') {
        
        header('WWW-Authenticate: Basic realm="Admin Area"');
        header('HTTP/1.0 401 Unauthorized');
        echo 'Akses ditolak';
        exit;
    }
    
    $this->load->model('guest_model');
    $this->load->helper(['url', 'download']);
}
```

#### B. Tambahkan Session-Based Login (Lebih Baik)

Buat controller `Auth.php` untuk login/logout dan gunakan session untuk verifikasi admin.

#### C. Aktifkan CSRF Protection

Edit `application/config/config.php`:

```php
$config['csrf_protection'] = TRUE;
$config['csrf_token_name'] = 'csrf_token';
$config['csrf_cookie_name'] = 'csrf_cookie';
$config['csrf_expire'] = 7200; // 2 jam
$config['csrf_regenerate'] = TRUE;
```

---

## 🐛 Troubleshooting

### Problem 1: Error "404 Page Not Found"

**Solusi**:
1. Pastikan mod_rewrite Apache sudah aktif
2. Buat file `.htaccess` di root folder:
   ```apache
   RewriteEngine On
   RewriteCond %{REQUEST_FILENAME} !-f
   RewriteCond %{REQUEST_FILENAME} !-d
   RewriteRule ^(.*)$ index.php/$1 [L]
   ```
3. Atau akses dengan: `http://localhost/tamu/index.php/guestbook`

### Problem 2: Database Connection Error

**Solusi**:
1. Cek konfigurasi di `application/config/database.php`
2. Pastikan MySQL/MariaDB sudah running
3. Test koneksi dengan:
   ```php
   // Di controller
   if ($this->db->conn_id) {
       echo "Database terkoneksi!";
   } else {
       echo "Database error: " . $this->db->error();
   }
   ```

### Problem 3: Session Error

**Solusi**:
1. Pastikan folder `application/cache` ada dan writable:
   ```powershell
   # Buat folder jika belum ada
   New-Item -Path "application/cache" -ItemType Directory -Force
   ```
2. Set permission (untuk Linux/Mac):
   ```bash
   chmod -R 777 application/cache
   ```

### Problem 4: Form Validation Tidak Muncul

**Solusi**:
1. Pastikan sudah load library `form_validation`
2. Pastikan sudah load helper `form`
3. Cek di view sudah panggil `form_error()` dengan benar

---

## 📝 Catatan Pengembangan

### Validasi Form

Aplikasi ini menggunakan **CodeIgniter Form Validation** dengan aturan:

| Field     | Aturan                              | Pesan Error                          |
|-----------|-------------------------------------|--------------------------------------|
| `name`    | required, max_length[200]           | Nama harus diisi, maks 200 karakter  |
| `email`   | valid_email, max_length[200]        | Format email tidak valid             |
| `message` | required                            | Pesan harus diisi                    |

### Filter Tanggal

- Format input: `YYYY-MM-DD` (HTML5 date input)
- Query menggunakan `BETWEEN` dengan waktu `00:00:00` sampai `23:59:59`
- Jika filter kosong, semua data ditampilkan

### Export CSV

- Header CSV: `ID, Nama, Email, Pesan, Tanggal Dibuat`
- Encoding: UTF-8
- Delimiter: koma (`,`)
- File disimpan di memory (tidak ke disk) lalu langsung di-stream ke browser

---

## 🚀 Ide Pengembangan Lebih Lanjut

1. **Pagination**: Tambahkan pagination untuk daftar pesan yang banyak
2. **Search**: Fitur pencarian berdasarkan nama atau kata kunci
3. **CAPTCHA**: Tambahkan Google reCAPTCHA untuk mencegah spam
4. **Reply**: Fitur balas pesan dari admin
5. **Status**: Tambahkan status (baru/dibaca/dijawab)
6. **Soft Delete**: Fitur hapus pesan (soft delete dengan flag)
7. **Email Notification**: Kirim email ke admin saat ada pesan baru
8. **Dashboard**: Statistik jumlah pesan per hari/minggu/bulan
9. **Rate Limiting**: Batasi jumlah submit per IP per jam
10. **Admin Panel**: Panel admin yang lebih lengkap dengan autentikasi

---

## 📞 Bantuan & Dukungan

Jika mengalami masalah atau memiliki pertanyaan:

1. **Dokumentasi CI3**: https://codeigniter.com/userguide3/
2. **Forum CI Indonesia**: https://forum.codeigniter.com/
3. **Stack Overflow**: Tag `codeigniter-3`

---

## 📄 Lisensi

Aplikasi ini dibuat untuk keperluan pembelajaran dan dapat digunakan secara bebas.

---

## 👨‍💻 Kontributor

- **Developer**: Your Name
- **Framework**: CodeIgniter 3.1.x
- **Database**: MySQL 5.6+
- **Frontend**: Bootstrap 4.6.2

---

## 📚 Referensi

- [CodeIgniter 3 User Guide](https://codeigniter.com/userguide3/)
- [Bootstrap 4 Documentation](https://getbootstrap.com/docs/4.6/)
- [PHP Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)

---

**Selamat menggunakan Aplikasi Buku Tamu! 🎉**

#   b u k u t a m u  
 