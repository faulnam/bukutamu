/*
|--------------------------------------------------------------------------
| CONTOH KONFIGURASI - Database
|--------------------------------------------------------------------------
| File ini adalah contoh konfigurasi untuk application/config/database.php
| Copy pengaturan ini ke file database.php Anda
|--------------------------------------------------------------------------
*/

$db['default'] = array(
    'dsn'   => '',
    'hostname' => 'localhost',        // Host database MySQL (biasanya localhost)
    'username' => 'root',             // Username MySQL (sesuaikan dengan setup Anda)
    'password' => '',                 // Password MySQL (kosongkan jika default XAMPP)
    'database' => 'buku_tamu',        // Nama database yang sudah dibuat
    'dbdriver' => 'mysqli',           // Driver database (gunakan mysqli)
    'dbprefix' => '',                 // Prefix tabel (kosongkan jika tidak ada)
    'pconnect' => FALSE,              // Persistent connection (FALSE untuk keamanan)
    'db_debug' => (ENVIRONMENT !== 'production'), // Debug mode (FALSE di production)
    'cache_on' => FALSE,              // Cache query (FALSE untuk development)
    'cachedir' => '',                 // Folder cache
    'char_set' => 'utf8mb4',          // Character set (utf8mb4 untuk emoji support)
    'dbcollat' => 'utf8mb4_unicode_ci', // Collation
    'swap_pre' => '',
    'encrypt' => FALSE,               // Enkripsi koneksi (TRUE jika gunakan SSL)
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => TRUE            // Save query log (FALSE di production)
);

/*
|--------------------------------------------------------------------------
| Catatan Konfigurasi
|--------------------------------------------------------------------------
|
| 1. XAMPP (Windows):
|    - hostname: localhost
|    - username: root
|    - password: (kosong)
|    - port: 3306
|
| 2. MAMP (Mac):
|    - hostname: localhost
|    - username: root
|    - password: root
|    - port: 8889
|
| 3. LAMP (Linux):
|    - hostname: localhost
|    - username: (sesuai setup)
|    - password: (sesuai setup)
|    - port: 3306
|
| 4. Production Server:
|    - hostname: (IP server atau domain)
|    - username: (username database)
|    - password: (password kuat)
|    - encrypt: TRUE (jika gunakan SSL)
|    - db_debug: FALSE (jangan tampilkan error ke user)
|    - save_queries: FALSE (untuk performa)
|
|--------------------------------------------------------------------------
*/
