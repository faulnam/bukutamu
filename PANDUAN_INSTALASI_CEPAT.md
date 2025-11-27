# 🚀 Panduan Instalasi Cepat

Panduan step-by-step untuk menginstall aplikasi buku tamu dalam **5 menit**.

---

## ⚡ Quick Start (XAMPP Windows)

### 1️⃣ Download & Extract CodeIgniter

```powershell
# Download CodeIgniter 3 dari: https://codeigniter.com/userguide3/installation/downloads.html
# Extract ke folder: d:\xampp\htdocs\tamu
```

### 2️⃣ Copy File Aplikasi

```powershell
# Copy semua file dari d:\gabut\tamu\application\ ke d:\xampp\htdocs\tamu\application\
Copy-Item -Path "d:\gabut\tamu\application\*" -Destination "d:\xampp\htdocs\tamu\application\" -Recurse -Force
```

### 3️⃣ Buat Database

Buka phpMyAdmin (http://localhost/phpmyadmin) atau MySQL command line:

```sql
CREATE DATABASE buku_tamu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE buku_tamu;
```

Kemudian import file SQL:

```powershell
# Via command line
cd C:\xampp\mysql\bin
.\mysql.exe -u root -p buku_tamu < "d:\gabut\tamu\sql\create_table.sql"
```

**Atau via phpMyAdmin**:
- Pilih database `buku_tamu`
- Tab "Import"
- Pilih file `d:\gabut\tamu\sql\create_table.sql`
- Klik "Go"

### 4️⃣ Edit Konfigurasi Database

Edit file: `d:\xampp\htdocs\tamu\application\config\database.php`

```php
$db['default'] = array(
    // ... kode lain ...
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',              // Kosongkan jika default XAMPP
    'database' => 'buku_tamu',
    // ... kode lain ...
);
```

### 5️⃣ Edit Konfigurasi Autoload

Edit file: `d:\xampp\htdocs\tamu\application\config\autoload.php`

```php
$autoload['libraries'] = array('database', 'session');
$autoload['helper'] = array('url', 'form');
```

### 6️⃣ Edit Base URL

Edit file: `d:\xampp\htdocs\tamu\application\config\config.php`

```php
$config['base_url'] = 'http://localhost/tamu/';
```

### 7️⃣ Jalankan Aplikasi

Buka browser dan akses:

**Form Publik**:
```
http://localhost/tamu/index.php/guestbook
```

**Admin**:
```
http://localhost/tamu/index.php/admin
```

---

## 🎯 Checklist Instalasi

- [ ] CodeIgniter 3 sudah di-extract ke `d:\xampp\htdocs\tamu`
- [ ] File aplikasi sudah di-copy ke folder `application`
- [ ] Database `buku_tamu` sudah dibuat
- [ ] Tabel `guestbook_entries` sudah di-import
- [ ] File `database.php` sudah dikonfigurasi
- [ ] File `autoload.php` sudah dikonfigurasi
- [ ] File `config.php` sudah set base_url
- [ ] XAMPP Apache dan MySQL sudah running
- [ ] Aplikasi bisa diakses via browser

---

## ❌ Troubleshooting Cepat

### Problem: 404 Page Not Found

**Solusi**: Akses dengan `index.php` di URL:
```
http://localhost/tamu/index.php/guestbook
```

### Problem: Database Connection Error

**Solusi**: 
1. Cek MySQL sudah running di XAMPP Control Panel
2. Cek username/password di `database.php`
3. Cek database `buku_tamu` sudah dibuat

### Problem: Blank Page

**Solusi**: Enable error reporting di `index.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

---

## 📞 Butuh Bantuan?

Baca dokumentasi lengkap di: [README.md](README.md)
