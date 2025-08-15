<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

include 'koneksi.php';

//Ambil total penjualan (SUM seluruh bulan)
$qProduksi = mysqli_query($conn, "
  SELECT 
    SUM(
      COALESCE(jan,0) + 
      COALESCE(feb,0) + 
      COALESCE(mar,0) + 
      COALESCE(apr,0) + 
      COALESCE(mei,0) + 
      COALESCE(jun,0)
    ) AS total_penjualan
  FROM penjualan
");

if (!$qProduksi) {
  die("Query error (SUM): " . mysqli_error($conn));
}

$totalPenjualanData = mysqli_fetch_assoc($qProduksi);
$totalPenjualan = $totalPenjualanData['total_penjualan'] ?? 0;

//Ambil semua data penjualan
$query = "SELECT * FROM penjualan ORDER BY id DESC";
$result = mysqli_query($conn, $query);
if (!$result) {
  die("Query error (Data): " . mysqli_error($conn));
}

//Hitung jumlah baris (untuk mendeteksi data kosong)
$dataKosong = mysqli_num_rows($result) === 0;

//Hitung total negara
$totalNegara = mysqli_num_rows($result);

//Persiapan variabel untuk rekap penjualan tertinggi
$penjualanTertinggi = [
  'negara' => '-',
  'jumlah' => 0
];

$months = ['jan', 'feb', 'mar', 'apr', 'mei', 'jun'];

//Query total penjualan per negara ASCENDING
$qNegara = mysqli_query($conn, "
  SELECT 
    negara,
    (COALESCE(jan,0) + COALESCE(feb,0) + COALESCE(mar,0) +
     COALESCE(apr,0) + COALESCE(mei,0) + COALESCE(jun,0)
    ) AS total_penjualan
  FROM penjualan
  ORDER BY total_penjualan ASC
");

if (!$qNegara) {
  die("Query error (Negara): " . mysqli_error($conn));
}

// 🔹 Simpan hasil query negara dalam array
$negaraData = [];
while ($r = mysqli_fetch_assoc($qNegara)) {
  $negaraData[] = $r;
}

// 🔹 Cari negara terendah, sedang, tertinggi
$terendah = $negaraData[0]['negara'] ?? '';

$sedangIndex = floor(count($negaraData) / 2);
$sedang = $negaraData[$sedangIndex]['negara'] ?? '';

$tertinggi = end($negaraData)['negara'] ?? '';

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Penjualan</title>
  <link rel="icon" href="assets/img/logo.png" type="image/png">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #f9f9fc, #e0e7ff);
      font-family: 'Segoe UI', sans-serif;
      color: #333;
    }
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 230px;
      height: 100%;
      background-color: #1e293b;
      color: #fff;
      padding: 25px 15px;
    }
    .sidebar .profile {
      text-align: center;
      margin-bottom: 30px;
    }
    .sidebar a {
      display: block;
      color: #cbd5e1;
      padding: 10px 15px;
      text-decoration: none;
      border-radius: 6px;
      margin-bottom: 10px;
    }
    .sidebar a:hover {
      background-color: #334155;
      color: #fff;
    }
    .main-content {
      margin-left: 250px;
      padding: 40px;
    }
    .section-title {
      font-weight: 600;
      color: #1e3a8a;
      margin-bottom: 25px;
    }
      h5 span {
      font-weight: 600;
    }
     .card p {
      margin: 0;
      font-weight: 500;
    }
     .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.05);
      transition: 0.2s;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    thead {
      background-color: #0d6efd;
      color: #fff;
    }
    footer {
      text-align: center;
      font-size: 14px;
      color: #999;
      margin-top: 60px;
    }
    @media (max-width: 768px) {
      .main-content {
        margin-left: 0;
        padding: 20px;
      }
      .sidebar {
        display: none;
      }
    }

    @media (max-width: 768px) {
   .main-content {
    margin: 0;
    padding: 15px;
  }

   .table thead {
    display: none;
  }

   .table tbody td {
    display: block;
    text-align: left;
    padding-left: 50%;
    position: relative;
    border: none;
    border-bottom: 1px solid #dee2e6;
  }

   .table tbody td::before {
    position: absolute;
    top: 12px;
    left: 12px;
    width: 45%;
    white-space: nowrap;
    font-weight: bold;
    color: #6c757d;
  }

   .table tbody tr {
    margin-bottom: 1rem;
    display: block;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 10px;
    background-color: #fff;
  }
}

  </style>
</head>
<body>

<div class="sidebar">
  <div class="profile">
    <h5><i class="fas fa-user-circle"></i> Halo</h5>
    <small><?= htmlspecialchars($_SESSION['username'] ?? 'User'); ?></small>
  </div>
    <a href="profile.php"><i class="fas fa-home me-2"></i> Startseite</a>
    <a href="admin.php"><i class="fas fa-database"></i> Daten</a>
    <a href="produk.php"><i class="fas fa-box-open"></i> Produk</a>
    <a href="prediksi.php"><i class="fas fa-chart-line"></i> Prediksi</a>
  <a href="logout.php" onclick="return confirm('Yakin ingin logout?')"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
</div>

<!-- Sidebar Mobile -->
<div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Menu</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <a href="profile.php"><i class="fas fa-home me-2"></i> Startseite</a>
    <a href="admin.php"><i class="fas fa-database"></i> Daten</a>
    <a href="produk.php"><i class="fas fa-box-open"></i> Produk</a>
    <a href="prediksi.php"><i class="fas fa-chart-line"></i> Prediksi</a>
    <a href="logout.php" class="text-danger d-block"><i class="fas fa-sign-out-alt me-2"></i> Abmelden</a>
  </div>
</div>

<div class="main-content">
  <h2 class="section-title"><i class="fas fa-chart-line text-primary me-2"></i>Data Penjualan</h2>
  <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
<div class="d-flex justify-content-end mb-4">
  <a href="index.php" class="btn btn-secondary">
    <i class="fas fa-arrow-left me-2"></i> Zurück
  </a>
</div>

  <!-- Ringkasan -->
  <div class="row mb-5">
    <div class="col-md-4">
      <div class="card p-4 text-center bg-white">
        <h6 class="text-muted"><i class="fas fa-flag"></i> Total Negara</h6>
        <h4 class="fw-bold"><?= $totalNegara; ?></h4>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-4 text-center bg-white">
        <h6 class="text-muted"><i class="fas fa-boxes"></i> Total Penjualan</h6>
        <h4 class="fw-bold text-success"><?= number_format($totalPenjualan); ?> Unit</h4>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-4 text-center bg-white">
        <h6 class="text-muted"><i class="fas fa-trophy"></i> Penjualan Tertinggi</h6>
        <h4 class="fw-bold"> Local </h4>
      </div>
    </div>
  </div>

  <?php if (!$dataKosong): ?>

    <!-- Tabel -->
<h4 class="section-title"><i class="fas fa-table me-2"></i>Rekapitulasi Penjualan (Januari - Juni 2024)</h4>

<div class="table-responsive mb-5">
  <table class="table table-striped table-bordered align-middle text-center shadow-sm">
    <thead class="table-primary">
      <tr class="align-middle">
        <th scope="col">Negara</th>
        <?php foreach ($months as $m): ?>
          <th scope="col"><?= ucfirst($m); ?></th>
        <?php endforeach; ?>
      </tr>
    </thead>
    <tbody class="table-light">
      <?php mysqli_data_seek($result, 0); while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td class="fw-bold text-primary"><?= htmlspecialchars($row['negara']); ?></td>
          <?php foreach ($months as $m): ?>
            <td><?= number_format($row[$m]); ?></td>
          <?php endforeach; ?>
        </tr>
      <?php endwhile; ?>
    </tbody>
    </table>
   </div>

    <!-- Ringkasan Klasifikasi -->
    <h4 class="section-title"><i class="fas fa-sort-amount-down me-2"></i>Klasifikasi Negara</h4>
    <div class="row">
      <div class="col-md-4">
        <div class="card p-3 bg-white mb-3">
          <h6 class="text-muted">Penjualan Terendah</h6>
          <p><?= htmlspecialchars($terendah); ?></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 bg-white mb-3">
          <h6 class="text-muted">Penjualan Sedang</h6>
          <p><?= htmlspecialchars($sedang); ?></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 bg-white mb-3">
          <h6 class="text-muted">Penjualan Tertinggi</h6>
          <p><?= htmlspecialchars($tertinggi); ?></p>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="alert alert-warning text-center mt-5">
      <i class="fas fa-info-circle me-2"></i>Data penjualan belum tersedia.
    </div>
  <?php endif; ?>
</div>

</body>
</html>
