/*
|--------------------------------------------------------------------------
| CONTOH KONFIGURASI - Routes
|--------------------------------------------------------------------------
| File ini adalah contoh konfigurasi untuk application/config/routes.php
| Copy pengaturan ini ke file routes.php Anda
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Default Controller
|--------------------------------------------------------------------------
| Controller yang akan dipanggil saat user akses root URL (/)
|--------------------------------------------------------------------------
*/
$route['default_controller'] = 'guestbook';

/*
| Artinya:
| http://localhost/tamu/ akan memanggil controller Guestbook method index()
*/

/*
|--------------------------------------------------------------------------
| 404 Override
|--------------------------------------------------------------------------
| Controller yang akan dipanggil jika halaman tidak ditemukan
|--------------------------------------------------------------------------
*/
$route['404_override'] = '';

/*
| Contoh custom 404 page:
| $route['404_override'] = 'errors/page_not_found';
*/

/*
|--------------------------------------------------------------------------
| Translate URI Dashes
|--------------------------------------------------------------------------
| Mengizinkan penggunaan dash (-) di URL yang akan dikonversi ke underscore (_)
|--------------------------------------------------------------------------
*/
$route['translate_uri_dashes'] = FALSE;

/*
| Jika TRUE:
| http://localhost/tamu/guest-book akan memanggil method guest_book()
*/

/*
|--------------------------------------------------------------------------
| Custom Routes - Guestbook (Public)
|--------------------------------------------------------------------------
*/

// Route untuk halaman form buku tamu
$route['guestbook'] = 'guestbook/index';
/*
| URL: http://localhost/tamu/guestbook
| Controller: Guestbook
| Method: index()
*/

// Route untuk submit form
$route['guestbook/submit'] = 'guestbook/submit';
/*
| URL: http://localhost/tamu/guestbook/submit
| Controller: Guestbook
| Method: submit()
*/

/*
|--------------------------------------------------------------------------
| Custom Routes - Admin
|--------------------------------------------------------------------------
*/

// Route untuk halaman admin list
$route['admin'] = 'admin/index';
/*
| URL: http://localhost/tamu/admin
| Controller: Admin
| Method: index()
*/

// Route untuk export CSV
$route['admin/export_csv'] = 'admin/export_csv';
/*
| URL: http://localhost/tamu/admin/export_csv
| Controller: Admin
| Method: export_csv()
*/

// Route untuk export dengan filter (query string)
// Tidak perlu didefinisikan karena sudah handled oleh route admin/export_csv
/*
| URL dengan filter:
| http://localhost/tamu/admin/export_csv?start_date=2025-01-01&end_date=2025-12-31
*/

/*
|--------------------------------------------------------------------------
| Contoh Custom Routes Lainnya
|--------------------------------------------------------------------------
*/

/*
// Route dengan parameter dinamis
$route['guest/(:num)'] = 'guestbook/view/$1';
// URL: /guest/123 -> Guestbook::view(123)

// Route dengan wildcard
$route['products/(:any)'] = 'catalog/product_lookup';
// URL: /products/shoes -> Catalog::product_lookup('shoes')

// Route dengan regex
$route['products/([a-z]+)/(\d+)'] = 'catalog/product_lookup_by_id/$1/$2';
// URL: /products/shoes/123 -> Catalog::product_lookup_by_id('shoes', 123)

// Route untuk clean URL (menghilangkan index.php)
// Membutuhkan .htaccess dengan mod_rewrite
*/

/*
|--------------------------------------------------------------------------
| Catatan Penting
|--------------------------------------------------------------------------
|
| 1. Routes dibaca dari ATAS ke BAWAH
|    Route yang lebih spesifik harus di atas route yang general
|
| 2. Wildcard yang tersedia:
|    (:any)      = Match karakter apapun
|    (:num)      = Match angka saja
|    (:alpha)    = Match huruf saja
|    (:alphanum) = Match huruf dan angka
|    ([regex])   = Match custom regex pattern
|
| 3. Query string tetap bisa digunakan meski ada route
|    Contoh: /admin?start_date=2025-01-01
|
| 4. Untuk menghilangkan index.php dari URL, gunakan .htaccess:
|
|    RewriteEngine On
|    RewriteCond %{REQUEST_FILENAME} !-f
|    RewriteCond %{REQUEST_FILENAME} !-d
|    RewriteRule ^(.*)$ index.php/$1 [L]
|
|    Dan set di config.php:
|    $config['index_page'] = '';
|
|--------------------------------------------------------------------------
*/
