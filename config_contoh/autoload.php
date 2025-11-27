/*
|--------------------------------------------------------------------------
| CONTOH KONFIGURASI - Autoload
|--------------------------------------------------------------------------
| File ini adalah contoh konfigurasi untuk application/config/autoload.php
| Copy pengaturan ini ke file autoload.php Anda
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Auto-load Libraries
|--------------------------------------------------------------------------
| Library yang akan di-load otomatis saat aplikasi dijalankan
|--------------------------------------------------------------------------
*/
$autoload['libraries'] = array('database', 'session');

/*
| Penjelasan:
| - 'database' : Load koneksi database otomatis
| - 'session'  : Load library session untuk flashdata dan user session
|
| Library lain yang bisa ditambahkan:
| - 'form_validation' : Jika semua controller butuh validasi
| - 'pagination'      : Jika hampir semua halaman butuh pagination
| - 'email'          : Jika aplikasi sering kirim email
*/

/*
|--------------------------------------------------------------------------
| Auto-load Helper Files
|--------------------------------------------------------------------------
| Helper yang akan di-load otomatis
|--------------------------------------------------------------------------
*/
$autoload['helper'] = array('url', 'form');

/*
| Penjelasan:
| - 'url'  : Helper untuk fungsi site_url(), base_url(), redirect(), dll
| - 'form' : Helper untuk form_open(), form_close(), form_error(), dll
|
| Helper lain yang bisa ditambahkan:
| - 'file'     : Untuk operasi file
| - 'date'     : Untuk format tanggal
| - 'text'     : Untuk manipulasi string
| - 'security' : Untuk XSS filtering manual
*/

/*
|--------------------------------------------------------------------------
| Auto-load Config Files
|--------------------------------------------------------------------------
| File konfigurasi custom yang akan di-load otomatis
|--------------------------------------------------------------------------
*/
$autoload['config'] = array();

/*
| Contoh:
| $autoload['config'] = array('app_config', 'custom_settings');
*/

/*
|--------------------------------------------------------------------------
| Auto-load Language Files
|--------------------------------------------------------------------------
| File bahasa yang akan di-load otomatis
|--------------------------------------------------------------------------
*/
$autoload['language'] = array();

/*
| Contoh untuk multi-language:
| $autoload['language'] = array('common', 'form_validation');
*/

/*
|--------------------------------------------------------------------------
| Auto-load Models
|--------------------------------------------------------------------------
| Model yang akan di-load otomatis
|--------------------------------------------------------------------------
*/
$autoload['model'] = array();

/*
| Catatan: TIDAK DIREKOMENDASIKAN untuk autoload model
| Lebih baik load model di constructor controller yang membutuhkan
|
| Contoh jika tetap ingin autoload:
| $autoload['model'] = array('guest_model');
*/
