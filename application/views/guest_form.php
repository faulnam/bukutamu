<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Buku Tamu - Isi Pesan Anda</title>
  <!-- Bootstrap CSS untuk styling -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.2/css/bootstrap.min.css">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .container {
      max-width: 800px;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
      margin-top: 50px;
    }
    h1 {
      color: #007bff;
      border-bottom: 3px solid #007bff;
      padding-bottom: 10px;
    }
    .form-label {
      font-weight: 600;
    }
    .admin-link {
      background-color: #f8f9fa;
      padding: 15px;
      border-radius: 5px;
      margin-top: 20px;
    }
  </style>
</head>
<body class="p-4">
<div class="container">
  <h1 class="mb-4">📖 Buku Tamu</h1>
  
  <!-- Pesan sukses (muncul setelah berhasil submit) -->
  <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <strong>✓ Berhasil!</strong> <?php echo $this->session->flashdata('success'); ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
  <?php endif; ?>

  <p class="text-muted mb-4">
    Silakan isi form di bawah ini untuk meninggalkan pesan Anda. 
    Semua field yang ditandai dengan <span class="text-danger">*</span> wajib diisi.
  </p>

  <!-- Form buku tamu - action ke guestbook/submit -->
  <?php echo form_open('guestbook/submit'); ?>

  <!-- Field: Nama (wajib) -->
  <div class="form-group">
    <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
    <input 
      type="text" 
      name="name" 
      id="name" 
      class="form-control <?php echo form_error('name') ? 'is-invalid' : ''; ?>" 
      value="<?php echo set_value('name'); ?>"
      placeholder="Masukkan nama lengkap Anda"
      maxlength="200"
    >
    <!-- Pesan error validasi untuk field nama -->
    <?php if (form_error('name')): ?>
      <div class="invalid-feedback d-block"><?php echo form_error('name'); ?></div>
    <?php endif; ?>
  </div>

  <!-- Field: Email (opsional) -->
  <div class="form-group">
    <label for="email" class="form-label">Email</label>
    <input 
      type="email" 
      name="email" 
      id="email" 
      class="form-control <?php echo form_error('email') ? 'is-invalid' : ''; ?>" 
      value="<?php echo set_value('email'); ?>"
      placeholder="contoh@email.com (opsional)"
      maxlength="200"
    >
    <small class="form-text text-muted">Email bersifat opsional. Kami tidak akan membagikan email Anda.</small>
    <!-- Pesan error validasi untuk field email -->
    <?php if (form_error('email')): ?>
      <div class="invalid-feedback d-block"><?php echo form_error('email'); ?></div>
    <?php endif; ?>
  </div>

  <!-- Field: Pesan (wajib) -->
  <div class="form-group">
    <label for="message" class="form-label">Pesan <span class="text-danger">*</span></label>
    <textarea 
      name="message" 
      id="message" 
      rows="5" 
      class="form-control <?php echo form_error('message') ? 'is-invalid' : ''; ?>"
      placeholder="Tulis pesan Anda di sini..."
    ><?php echo set_value('message'); ?></textarea>
    <!-- Pesan error validasi untuk field pesan -->
    <?php if (form_error('message')): ?>
      <div class="invalid-feedback d-block"><?php echo form_error('message'); ?></div>
    <?php endif; ?>
  </div>

  <!-- Tombol submit -->
  <button type="submit" class="btn btn-primary btn-lg btn-block">
    ✉️ Kirim Pesan
  </button>
  
  <?php echo form_close(); ?>

  <!-- Link ke halaman admin -->
  <div class="admin-link text-center">
    <small>
      <strong>Admin:</strong> Lihat semua pesan tamu di 
      <a href="<?php echo site_url('admin'); ?>" class="font-weight-bold">
        Halaman Admin
      </a>
    </small>
  </div>
</div>

<!-- Bootstrap JS (untuk alert close button) -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
