# 🏗️ Struktur Kode - Aplikasi Buku Tamu

Dokumentasi lengkap tentang struktur dan arsitektur kode aplikasi.

---

## 📐 Arsitektur Aplikasi

Aplikasi ini menggunakan **MVC (Model-View-Controller)** pattern dari CodeIgniter 3.

```
┌─────────────┐
│   Browser   │
└──────┬──────┘
       │ HTTP Request
       ↓
┌─────────────┐
│ index.php   │ ← Entry point
└──────┬──────┘
       │
       ↓
┌─────────────┐
│  Router     │ ← routes.php
└──────┬──────┘
       │
       ↓
┌─────────────┐
│ Controller  │ ← Guestbook.php / Admin.php
└──────┬──────┘
       │
       ├─────→ ┌─────────────┐
       │       │    Model    │ ← Guest_model.php
       │       └──────┬──────┘
       │              │
       │              ↓
       │       ┌─────────────┐
       │       │  Database   │ ← MySQL
       │       └─────────────┘
       │
       └─────→ ┌─────────────┐
               │    View     │ ← guest_form.php / admin_list.php
               └──────┬──────┘
                      │ HTML Response
                      ↓
               ┌─────────────┐
               │   Browser   │
               └─────────────┘
```

---

## 📁 Detail Struktur File

### 1. Controllers

#### `Guestbook.php` - Controller Halaman Publik

**Lokasi**: `application/controllers/Guestbook.php`

**Tanggung Jawab**:
- Menampilkan form buku tamu
- Memvalidasi input dari form
- Menyimpan data ke database melalui model
- Menampilkan pesan sukses/error

**Methods**:

```php
class Guestbook extends CI_Controller {
    
    // Constructor - Load dependencies
    public function __construct() {
        parent::__construct();
        $this->load->model('guest_model');
        $this->load->helper(['url', 'form']);
        $this->load->library('form_validation');
    }
    
    // Menampilkan form buku tamu
    // URL: /guestbook
    // Method: GET
    public function index() {
        $this->load->view('guest_form');
    }
    
    // Proses submit form
    // URL: /guestbook/submit
    // Method: POST
    public function submit() {
        // Set validation rules
        $this->form_validation->set_rules('name', 'Nama', 'trim|required|max_length[200]');
        $this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[200]');
        $this->form_validation->set_rules('message', 'Pesan', 'trim|required');
        
        // Validate
        if ($this->form_validation->run() === FALSE) {
            // Validation failed - show form with errors
            $this->load->view('guest_form');
            return;
        }
        
        // Validation passed - save to database
        $data = [
            'name' => $this->input->post('name', true),    // XSS clean
            'email' => $this->input->post('email', true),
            'message' => $this->input->post('message', true),
        ];
        
        $this->guest_model->insert_entry($data);
        
        // Set success message and redirect
        $this->session->set_flashdata('success', 'Terima kasih! Pesan Anda telah berhasil disimpan.');
        redirect('guestbook');
    }
}
```

**Flow Diagram**:

```
index() Method:
User → GET /guestbook → Load view 'guest_form' → Display form to user

submit() Method:
User → POST /guestbook/submit → Validate input
                                     │
                                     ├─ Valid → Insert to DB → Flash success → Redirect to index
                                     │
                                     └─ Invalid → Display form with errors
```

---

#### `Admin.php` - Controller Halaman Admin

**Lokasi**: `application/controllers/Admin.php`

**Tanggung Jawab**:
- Menampilkan daftar semua pesan
- Memproses filter berdasarkan tanggal
- Generate dan download CSV

**Methods**:

```php
class Admin extends CI_Controller {
    
    // Constructor
    public function __construct() {
        parent::__construct();
        $this->load->model('guest_model');
        $this->load->helper(['url', 'download']);
    }
    
    // Menampilkan daftar pesan dengan filter opsional
    // URL: /admin atau /admin?start_date=X&end_date=Y
    // Method: GET
    public function index() {
        // Get filter from query string
        $filter = [];
        $filter['start_date'] = $this->input->get('start_date');
        $filter['end_date'] = $this->input->get('end_date');
        
        // Get entries from model
        $data['entries'] = $this->guest_model->get_entries($filter);
        $data['filter'] = $filter;
        
        // Display view
        $this->load->view('admin_list', $data);
    }
    
    // Export data ke CSV
    // URL: /admin/export_csv atau /admin/export_csv?start_date=X&end_date=Y
    // Method: GET
    public function export_csv() {
        // Get filter from query string
        $filter = [];
        $filter['start_date'] = $this->input->get('start_date');
        $filter['end_date'] = $this->input->get('end_date');
        
        // Generate CSV content
        $csv = $this->guest_model->export_csv($filter);
        
        // Create filename with timestamp
        $filename = 'guestbook_export_'.date('Ymd_His').'.csv';
        
        // Set headers and output
        $this->output
            ->set_content_type('text/csv')
            ->set_header('Content-Disposition: attachment; filename="'.$filename.'"')
            ->set_output($csv);
    }
}
```

**Flow Diagram**:

```
index() Method:
User → GET /admin → Get filter from query string → Get entries from model → Display table

export_csv() Method:
User → GET /admin/export_csv → Get filter → Generate CSV → Set headers → Browser downloads file
```

---

### 2. Models

#### `Guest_model.php` - Model untuk Database Operations

**Lokasi**: `application/models/Guest_model.php`

**Tanggung Jawab**:
- Semua interaksi dengan database
- Insert data baru
- Query data dengan filter
- Generate CSV content

**Properties**:

```php
class Guest_model extends CI_Model {
    
    protected $table = 'guestbook_entries';  // Nama tabel
}
```

**Methods**:

```php
// Insert entry baru
// @param array $data Data yang akan disimpan
// @return int ID dari entry yang baru disimpan
public function insert_entry($data) {
    $insert = [
        'name' => $data['name'],
        'email' => !empty($data['email']) ? $data['email'] : null,
        'message' => $data['message'],
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    $this->db->insert($this->table, $insert);
    return $this->db->insert_id();
}

// Get all entries dengan filter opsional
// @param array $filter Filter berdasarkan tanggal
// @return array Array of entries
public function get_entries($filter = []) {
    // Apply date filters if provided
    if (!empty($filter['start_date'])) {
        $this->db->where('created_at >=', $filter['start_date'].' 00:00:00');
    }
    if (!empty($filter['end_date'])) {
        $this->db->where('created_at <=', $filter['end_date'].' 23:59:59');
    }
    
    // Order by newest first
    $this->db->order_by('created_at', 'DESC');
    
    // Execute query
    $query = $this->db->get($this->table);
    return $query->result_array();
}

// Export entries ke CSV
// @param array $filter Filter berdasarkan tanggal
// @return string CSV content
public function export_csv($filter = []) {
    $entries = $this->get_entries($filter);
    
    // Create CSV in memory
    $output = fopen('php://memory', 'w');
    
    // Write header row
    fputcsv($output, ['ID', 'Nama', 'Email', 'Pesan', 'Tanggal Dibuat']);
    
    // Write data rows
    foreach ($entries as $row) {
        fputcsv($output, [
            $row['id'], 
            $row['name'], 
            $row['email'], 
            $row['message'], 
            $row['created_at']
        ]);
    }
    
    // Get content
    rewind($output);
    $csv = stream_get_contents($output);
    fclose($output);
    
    return $csv;
}
```

**SQL Queries yang Dihasilkan**:

```sql
-- insert_entry()
INSERT INTO guestbook_entries (name, email, message, created_at) 
VALUES ('John', 'john@example.com', 'Hello', '2025-11-27 10:00:00');

-- get_entries() tanpa filter
SELECT * FROM guestbook_entries ORDER BY created_at DESC;

-- get_entries() dengan filter
SELECT * FROM guestbook_entries 
WHERE created_at >= '2025-01-01 00:00:00' 
AND created_at <= '2025-12-31 23:59:59'
ORDER BY created_at DESC;
```

---

### 3. Views

#### `guest_form.php` - View Form Buku Tamu (Publik)

**Lokasi**: `application/views/guest_form.php`

**Elemen UI**:
- Header dengan judul
- Alert untuk pesan sukses (flashdata)
- Form dengan 3 field:
  - Nama (input text, required)
  - Email (input email, opsional)
  - Pesan (textarea, required)
- Tombol submit
- Link ke halaman admin

**Teknologi**:
- HTML5
- Bootstrap 4.6.2
- PHP (untuk form helper dan validation)

**Struktur**:

```html
<!doctype html>
<html lang="id">
<head>
  <!-- Meta tags, title, Bootstrap CSS -->
</head>
<body>
  <div class="container">
    <h1>Buku Tamu</h1>
    
    <!-- Success alert (jika ada flashdata) -->
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success">...</div>
    <?php endif; ?>
    
    <!-- Form -->
    <?php echo form_open('guestbook/submit'); ?>
      
      <!-- Field: Nama -->
      <div class="form-group">
        <label>Nama *</label>
        <input type="text" name="name" 
               class="<?php echo form_error('name') ? 'is-invalid' : ''; ?>"
               value="<?php echo set_value('name'); ?>">
        <?php if (form_error('name')): ?>
          <div class="invalid-feedback">...</div>
        <?php endif; ?>
      </div>
      
      <!-- Field: Email -->
      <!-- Field: Pesan -->
      
      <button type="submit">Kirim Pesan</button>
    <?php echo form_close(); ?>
    
    <!-- Link ke admin -->
  </div>
</body>
</html>
```

**CodeIgniter Functions yang Digunakan**:

- `form_open()` - Generate opening form tag dengan CSRF token
- `form_close()` - Generate closing form tag
- `form_error('field')` - Display validation error untuk field
- `set_value('field')` - Preserve form value setelah submit
- `$this->session->flashdata('key')` - Get flash message
- `site_url('path')` - Generate URL

---

#### `admin_list.php` - View Daftar Pesan (Admin)

**Lokasi**: `application/views/admin_list.php`

**Elemen UI**:
- Header dengan judul dan counter
- Form filter tanggal dengan 2 date inputs
- Tombol Filter, Reset, dan Export CSV
- Tabel responsif dengan kolom:
  - ID
  - Nama
  - Email
  - Pesan
  - Tanggal Dibuat (dengan relative time)
- Link kembali ke halaman publik

**Fitur Khusus**:
- Date picker menggunakan HTML5 `<input type="date">`
- Email sebagai mailto link (clickable)
- Relative time ("X hari yang lalu")
- Responsive table dengan Bootstrap
- Empty state jika tidak ada data

**Struktur**:

```html
<!doctype html>
<html lang="id">
<head>
  <!-- Meta tags, title, Bootstrap CSS -->
</head>
<body>
  <div class="container">
    <h1>Admin - Daftar Pesan Buku Tamu</h1>
    
    <!-- Counter -->
    <span class="badge">Total Pesan: <?php echo count($entries); ?></span>
    
    <!-- Filter form -->
    <form method="get">
      <input type="date" name="start_date" value="...">
      <input type="date" name="end_date" value="...">
      <button type="submit">Filter</button>
      <a href="/admin">Reset</a>
      <a href="/admin/export_csv?...">Export CSV</a>
    </form>
    
    <!-- Table -->
    <table class="table">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Pesan</th>
          <th>Tanggal Dibuat</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($entries)): ?>
          <tr><td colspan="5">Belum ada pesan</td></tr>
        <?php else: ?>
          <?php foreach ($entries as $row): ?>
            <tr>
              <td><?php echo $row['id']; ?></td>
              <td><?php echo html_escape($row['name']); ?></td>
              <td>
                <?php if ($row['email']): ?>
                  <a href="mailto:<?php echo html_escape($row['email']); ?>">
                    <?php echo html_escape($row['email']); ?>
                  </a>
                <?php else: ?>
                  -
                <?php endif; ?>
              </td>
              <td><?php echo nl2br(html_escape($row['message'])); ?></td>
              <td>
                <?php 
                  $date = new DateTime($row['created_at']);
                  echo $date->format('d/m/Y H:i'); 
                ?>
                <br>
                <small><?php /* Relative time */ ?></small>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
```

**PHP Functions yang Digunakan**:

- `html_escape()` - Escape HTML entities (XSS protection)
- `nl2br()` - Convert newline ke `<br>` tag
- `count()` - Hitung jumlah entries
- `DateTime` - Format dan manipulasi tanggal

---

### 4. Database

#### Tabel: `guestbook_entries`

**Lokasi**: SQL di `sql/create_table.sql`

**Schema**:

```sql
CREATE TABLE `guestbook_entries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(200) NOT NULL,
  `email` VARCHAR(200) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Kolom**:

| Kolom | Tipe | Constraint | Default | Deskripsi |
|-------|------|------------|---------|-----------|
| `id` | INT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | - | ID unik untuk setiap entry |
| `name` | VARCHAR(200) | NOT NULL | - | Nama pengunjung |
| `email` | VARCHAR(200) | NULL | NULL | Email pengunjung (opsional) |
| `message` | TEXT | NOT NULL | - | Pesan dari pengunjung |
| `created_at` | DATETIME | NOT NULL | CURRENT_TIMESTAMP | Waktu entry dibuat |

**Index**:

- **Primary Key**: `id` - Untuk akses cepat by ID
- **Index**: `idx_created_at` - Untuk filter tanggal dan sorting

**Karakteristik**:

- **Engine**: InnoDB - Support foreign key, transaction
- **Charset**: utf8mb4 - Support emoji dan special characters
- **Collation**: utf8mb4_unicode_ci - Case-insensitive comparison

---

## 🔄 Data Flow

### Flow 1: Submit Form Buku Tamu

```
[User mengisi form di guest_form.php]
         ↓
[User klik "Kirim Pesan"]
         ↓
POST /guestbook/submit
         ↓
[Guestbook::submit() dipanggil]
         ↓
[Form validation dijalankan]
         ↓
┌────────┴────────┐
│                 │
Valid           Invalid
│                 │
↓                 ↓
[Get POST data]  [Load guest_form.php dengan error]
↓
[XSS clean data dengan input->post('name', true)]
↓
[Guest_model::insert_entry($data)]
↓
[INSERT query ke database]
↓
[Set flashdata success]
↓
[Redirect ke /guestbook]
↓
[guest_form.php tampil dengan alert success]
```

### Flow 2: Filter Pesan by Date

```
[User di halaman admin_list.php]
         ↓
[User input start_date dan end_date]
         ↓
[User klik "Filter"]
         ↓
GET /admin?start_date=2025-01-01&end_date=2025-12-31
         ↓
[Admin::index() dipanggil]
         ↓
[$filter['start_date'] = $this->input->get('start_date')]
[$filter['end_date'] = $this->input->get('end_date')]
         ↓
[Guest_model::get_entries($filter)]
         ↓
[Build WHERE clause berdasarkan filter]
         ↓
SELECT * FROM guestbook_entries 
WHERE created_at >= '2025-01-01 00:00:00' 
AND created_at <= '2025-12-31 23:59:59'
ORDER BY created_at DESC
         ↓
[Return array of results]
         ↓
[admin_list.php display filtered results]
```

### Flow 3: Export CSV

```
[User klik "Export CSV" di admin]
         ↓
GET /admin/export_csv?start_date=X&end_date=Y
         ↓
[Admin::export_csv() dipanggil]
         ↓
[Get filter dari query string]
         ↓
[Guest_model::export_csv($filter)]
         ↓
[Guest_model::get_entries($filter)] - Get data from DB
         ↓
[fopen('php://memory', 'w')] - Create CSV in memory
         ↓
[fputcsv() - Write header row]
         ↓
[Loop entries dan fputcsv() - Write data rows]
         ↓
[stream_get_contents()] - Get CSV content as string
         ↓
[Return CSV string ke controller]
         ↓
[Set headers:]
  Content-Type: text/csv
  Content-Disposition: attachment; filename="..."
         ↓
[Output CSV string]
         ↓
[Browser download file CSV]
```

---

## 🔒 Security Implementation

### 1. XSS (Cross-Site Scripting) Protection

**Input Sanitization**:

```php
// Di controller, saat ambil POST data
$name = $this->input->post('name', true);  // true = XSS clean
```

**Output Escaping**:

```php
// Di view, saat display data
<?php echo html_escape($row['name']); ?>
<?php echo nl2br(html_escape($row['message'])); ?>
```

### 2. SQL Injection Protection

**Menggunakan Active Record** (Query Builder):

```php
// Aman - parameter otomatis di-escape
$this->db->where('created_at >=', $date);
$this->db->insert($table, $data);

// JANGAN gunakan raw query seperti ini:
// $this->db->query("SELECT * FROM table WHERE id = " . $id);  // BAHAYA!
```

### 3. CSRF Protection (Opsional)

Bisa diaktifkan di `config/config.php`:

```php
$config['csrf_protection'] = TRUE;
$config['csrf_token_name'] = 'csrf_token';
$config['csrf_cookie_name'] = 'csrf_cookie';
```

Form helper akan otomatis inject CSRF token.

### 4. Validation

**Server-side validation** dengan Form Validation library:

```php
$this->form_validation->set_rules('name', 'Nama', 'trim|required|max_length[200]');
$this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[200]');
```

**Rules yang digunakan**:
- `trim` - Hapus whitespace di awal/akhir
- `required` - Field wajib diisi
- `max_length[n]` - Maksimal n karakter
- `valid_email` - Format email harus valid

---

## 📊 Database Query Optimization

### 1. Index pada Kolom yang Sering Di-query

```sql
-- Index pada created_at untuk filter tanggal
INDEX `idx_created_at` (`created_at`)
```

**Benefit**:
- Query filter tanggal lebih cepat
- Sorting by created_at lebih efisien

### 2. Efficient Date Range Query

```php
// Menggunakan BETWEEN equivalent
$this->db->where('created_at >=', $start_date.' 00:00:00');
$this->db->where('created_at <=', $end_date.' 23:59:59');
```

Menghasilkan query:

```sql
WHERE created_at >= '2025-01-01 00:00:00' 
AND created_at <= '2025-12-31 23:59:59'
```

### 3. Limit Query (Jika Perlu)

Untuk pagination di masa depan:

```php
$this->db->limit($per_page, $offset);
```

---

## 🎨 UI/UX Design Patterns

### 1. Form Validation Feedback

**Pattern**: Inline validation dengan Bootstrap

```html
<input class="form-control <?php echo form_error('name') ? 'is-invalid' : ''; ?>">
<?php if (form_error('name')): ?>
  <div class="invalid-feedback"><?php echo form_error('name'); ?></div>
<?php endif; ?>
```

**Benefit**:
- User langsung tau field mana yang error
- Error message clear dan spesifik

### 2. Flash Messages

**Pattern**: Session flashdata untuk notifikasi

```php
// Set di controller
$this->session->set_flashdata('success', 'Pesan berhasil disimpan');

// Display di view
<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success">
    <?php echo $this->session->flashdata('success'); ?>
  </div>
<?php endif; ?>
```

**Benefit**:
- Notifikasi hanya muncul sekali
- Auto-dismiss setelah redirect

### 3. Empty State

**Pattern**: Informative message saat tidak ada data

```html
<?php if (empty($entries)): ?>
  <tr>
    <td colspan="5" class="text-center text-muted">
      <strong>Belum ada pesan tamu.</strong><br>
      <small>Pesan akan muncul di sini setelah pengunjung mengisi form.</small>
    </td>
  </tr>
<?php endif; ?>
```

**Benefit**:
- User tidak bingung saat tabel kosong
- Clear action item

### 4. Relative Time

**Pattern**: Tampilkan "X hari yang lalu" selain tanggal lengkap

```php
$now = new DateTime();
$date = new DateTime($row['created_at']);
$diff = $now->diff($date);

if ($diff->days == 0) {
    echo "Hari ini";
} elseif ($diff->days == 1) {
    echo "Kemarin";
} else {
    echo $diff->days . " hari yang lalu";
}
```

**Benefit**:
- Lebih human-readable
- User langsung tau seberapa baru pesan

---

## 🧩 Extensibility Points

### Tempat untuk Menambahkan Fitur Baru

#### 1. Authentication untuk Admin

**Di**: `Admin.php` constructor

```php
public function __construct() {
    parent::__construct();
    
    // Tambahkan check autentikasi di sini
    if (!$this->session->userdata('is_admin')) {
        redirect('auth/login');
    }
    
    // ... load model, helper, dll
}
```

#### 2. Pagination

**Di**: `Guest_model.php` method `get_entries()`

```php
public function get_entries($filter = [], $limit = null, $offset = 0) {
    // ... existing code ...
    
    if ($limit !== null) {
        $this->db->limit($limit, $offset);
    }
    
    // ... existing code ...
}
```

**Di**: `Admin.php` method `index()`

```php
// Load pagination library
$this->load->library('pagination');

// Config pagination
$config['base_url'] = site_url('admin/index');
$config['total_rows'] = $this->guest_model->count_entries($filter);
$config['per_page'] = 20;

// ... create pagination links ...
```

#### 3. Search Functionality

**Di**: `Guest_model.php`

```php
public function search($keyword, $filter = []) {
    $this->db->group_start();
    $this->db->like('name', $keyword);
    $this->db->or_like('message', $keyword);
    $this->db->or_like('email', $keyword);
    $this->db->group_end();
    
    // Apply date filter if provided
    if (!empty($filter['start_date'])) {
        $this->db->where('created_at >=', $filter['start_date'].' 00:00:00');
    }
    // ... dst
}
```

#### 4. Email Notification

**Di**: `Guestbook.php` method `submit()` setelah insert

```php
$insert_id = $this->guest_model->insert_entry($data);

// Send email notification
$this->load->library('email');
$this->email->from('noreply@example.com', 'Buku Tamu');
$this->email->to('admin@example.com');
$this->email->subject('Pesan Baru dari ' . $data['name']);
$this->email->message('Ada pesan baru di buku tamu...');
$this->email->send();
```

#### 5. Soft Delete

**Schema change**:

```sql
ALTER TABLE guestbook_entries 
ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL;
```

**Di**: `Guest_model.php`

```php
public function get_entries($filter = [], $show_deleted = false) {
    if (!$show_deleted) {
        $this->db->where('deleted_at IS NULL');
    }
    // ... existing code ...
}

public function soft_delete($id) {
    $this->db->where('id', $id);
    $this->db->update($this->table, ['deleted_at' => date('Y-m-d H:i:s')]);
}
```

---

## 🧪 Testing Points

### Unit Testing (Model)

```php
class Guest_model_test extends TestCase {
    
    public function test_insert_entry() {
        $data = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'message' => 'Test message'
        ];
        
        $id = $this->guest_model->insert_entry($data);
        $this->assertGreaterThan(0, $id);
    }
    
    public function test_get_entries_with_filter() {
        $filter = [
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31'
        ];
        
        $entries = $this->guest_model->get_entries($filter);
        $this->assertIsArray($entries);
    }
}
```

### Integration Testing (Controller)

```php
class Guestbook_test extends TestCase {
    
    public function test_submit_form_with_valid_data() {
        $_POST = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'message' => 'Test message'
        ];
        
        $this->request('POST', 'guestbook/submit');
        $this->assertRedirect('guestbook');
    }
    
    public function test_submit_form_with_invalid_data() {
        $_POST = ['name' => '']; // Empty name
        
        $this->request('POST', 'guestbook/submit');
        $this->assertContains('Nama harus diisi', $this->output);
    }
}
```

---

## 📝 Code Standards

### Naming Conventions

**Classes**: PascalCase
```php
class Guest_model extends CI_Model
class Guestbook extends CI_Controller
```

**Methods**: camelCase atau snake_case
```php
public function insert_entry()
public function get_entries()
public function export_csv()
```

**Variables**: snake_case
```php
$guest_model
$filter_data
$start_date
```

**Database**: snake_case
```sql
guestbook_entries
created_at
```

### Commenting

```php
/**
 * Method description
 * 
 * @param array $data Input data
 * @return int Insert ID
 */
public function insert_entry($data) {
    // Implementation
}
```

### Indentation

- 4 spaces (bukan tab)
- Opening brace pada baris yang sama (untuk method)

```php
public function method_name() {
    // code
}
```

---

## 🔧 Configuration Files

### `config/database.php`

```php
$db['default'] = array(
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'buku_tamu',
    // ... dll
);
```

### `config/autoload.php`

```php
$autoload['libraries'] = array('database', 'session');
$autoload['helper'] = array('url', 'form');
```

### `config/routes.php`

```php
$route['default_controller'] = 'guestbook';
$route['admin'] = 'admin/index';
$route['admin/export_csv'] = 'admin/export_csv';
```

---

## 📚 Referensi Kode

### CodeIgniter Functions yang Digunakan

| Function | Purpose | File |
|----------|---------|------|
| `$this->load->model()` | Load model | Controllers |
| `$this->load->view()` | Load view | Controllers |
| `$this->load->library()` | Load library | Controllers |
| `$this->load->helper()` | Load helper | Controllers |
| `$this->input->post()` | Get POST data | Controllers |
| `$this->input->get()` | Get GET data | Controllers |
| `$this->form_validation->set_rules()` | Set validation rules | Controllers |
| `$this->form_validation->run()` | Run validation | Controllers |
| `$this->session->set_flashdata()` | Set flash message | Controllers |
| `$this->session->flashdata()` | Get flash message | Views |
| `$this->db->insert()` | Insert data | Model |
| `$this->db->get()` | Execute SELECT query | Model |
| `$this->db->where()` | Add WHERE clause | Model |
| `$this->db->order_by()` | Add ORDER BY clause | Model |
| `form_open()` | Generate form tag | Views |
| `form_close()` | Close form tag | Views |
| `form_error()` | Display validation error | Views |
| `set_value()` | Preserve form value | Views |
| `site_url()` | Generate URL | Views |
| `html_escape()` | Escape HTML | Views |
| `redirect()` | Redirect to URL | Controllers |

---

**Terakhir diupdate**: 27 November 2025
