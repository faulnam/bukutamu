<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin - Daftar Pesan Buku Tamu</title>
  <!-- Bootstrap CSS untuk styling -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.2/css/bootstrap.min.css">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .container {
      max-width: 1200px;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
      margin-top: 30px;
      margin-bottom: 30px;
    }
    h1 {
      color: #28a745;
      border-bottom: 3px solid #28a745;
      padding-bottom: 10px;
    }
    .filter-box {
      background-color: #f8f9fa;
      padding: 20px;
      border-radius: 5px;
      margin-bottom: 20px;
    }
    .table-responsive {
      margin-top: 20px;
    }
    .message-cell {
      max-width: 300px;
      white-space: pre-wrap;
      word-wrap: break-word;
    }
    .badge-count {
      font-size: 0.9rem;
      padding: 5px 10px;
    }
  </style>
</head>
<body class="p-4">
<div class="container">
  <h1 class="mb-4">🔐 Admin - Daftar Pesan Buku Tamu</h1>

  <!-- Info jumlah pesan -->
  <div class="mb-3">
    <span class="badge badge-info badge-count">
      Total Pesan: <?php echo count($entries); ?>
    </span>
  </div>

  <!-- Form filter berdasarkan tanggal -->
  <div class="filter-box">
    <h5 class="mb-3">📅 Filter Berdasarkan Tanggal</h5>
    <form method="get" class="form-inline">
      <div class="form-group mr-3 mb-2">
        <label for="start_date" class="mr-2">Dari Tanggal:</label>
        <input 
          type="date" 
          id="start_date" 
          name="start_date" 
          class="form-control" 
          value="<?php echo isset($filter['start_date']) ? $filter['start_date'] : ''; ?>"
        >
      </div>
      <div class="form-group mr-3 mb-2">
        <label for="end_date" class="mr-2">Sampai Tanggal:</label>
        <input 
          type="date" 
          id="end_date" 
          name="end_date" 
          class="form-control" 
          value="<?php echo isset($filter['end_date']) ? $filter['end_date'] : ''; ?>"
        >
      </div>
      <button type="submit" class="btn btn-primary mr-2 mb-2">
        🔍 Filter
      </button>
      <a href="<?php echo site_url('admin'); ?>" class="btn btn-secondary mr-2 mb-2">
        ↻ Reset Filter
      </a>
      <a href="<?php echo site_url('admin/export_csv?start_date='.($filter['start_date'] ?? '').'&end_date='.($filter['end_date'] ?? '')); ?>" class="btn btn-success mb-2">
        📥 Export CSV
      </a>
    </form>
  </div>

  <!-- Tabel daftar pesan -->
  <div class="table-responsive">
    <table class="table table-striped table-bordered table-hover">
      <thead class="thead-dark">
        <tr>
          <th style="width: 5%;">#</th>
          <th style="width: 15%;">Nama</th>
          <th style="width: 15%;">Email</th>
          <th style="width: 35%;">Pesan</th>
          <th style="width: 15%;">Tanggal Dibuat</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($entries)): ?>
          <!-- Jika tidak ada data -->
          <tr>
            <td colspan="5" class="text-center text-muted py-4">
              <strong>Belum ada pesan tamu.</strong><br>
              <small>Pesan akan muncul di sini setelah pengunjung mengisi form buku tamu.</small>
            </td>
          </tr>
        <?php else: ?>
          <!-- Loop untuk menampilkan setiap pesan -->
          <?php foreach ($entries as $row): ?>
            <tr>
              <!-- ID -->
              <td class="text-center">
                <strong><?php echo $row['id']; ?></strong>
              </td>
              
              <!-- Nama -->
              <td>
                <?php echo html_escape($row['name']); ?>
              </td>
              
              <!-- Email -->
              <td>
                <?php if (!empty($row['email'])): ?>
                  <a href="mailto:<?php echo html_escape($row['email']); ?>">
                    <?php echo html_escape($row['email']); ?>
                  </a>
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
              
              <!-- Pesan -->
              <td class="message-cell">
                <?php echo nl2br(html_escape($row['message'])); ?>
              </td>
              
              <!-- Tanggal dibuat -->
              <td>
                <?php 
                  // Format tanggal menjadi lebih readable
                  $date = new DateTime($row['created_at']);
                  echo $date->format('d/m/Y H:i'); 
                ?>
                <br>
                <small class="text-muted">
                  <?php 
                    // Tampilkan "berapa hari lalu"
                    $now = new DateTime();
                    $diff = $now->diff($date);
                    if ($diff->days == 0) {
                      echo "Hari ini";
                    } elseif ($diff->days == 1) {
                      echo "Kemarin";
                    } else {
                      echo $diff->days . " hari yang lalu";
                    }
                  ?>
                </small>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Link kembali ke halaman publik -->
  <div class="text-center mt-4">
    <a href="<?php echo site_url('guestbook'); ?>" class="btn btn-outline-primary">
      ← Kembali ke Halaman Publik
    </a>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
