<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

include 'koneksi.php';

// Ambil data dari tabel penjualan
$query = "SELECT * FROM penjualan ORDER BY id DESC";
$result = mysqli_query($conn, $query);

// Inisialisasi total bulanan untuk prod_result dan sales_result
$months = ['jan', 'feb', 'mar', 'apr', 'mei', 'jun'];
$prod_result = array_fill_keys($months, 0);
$sales_result = array_fill_keys($months, 0);

// Ambil dan jumlahkan data prod_result dan sales_result
$pieResult = mysqli_query($conn, "SELECT * FROM penjualan");
while ($row = mysqli_fetch_assoc($pieResult)) {
  foreach ($months as $month) {
    $prod_result[$month] += (int) $row[$month];
    $sales_result[$month] += (int) $row[$month]; // Asumsikan data untuk keduanya sama. Jika berbeda, ganti sesuai kebutuhan.
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f2f5;
      margin: 0;
    }

    .sidebar {
      position: fixed;
      left: 0;
      top: 0;
      width: 230px;
      height: 100%;
      background-color: #343a40;
      color: #fff;
      padding: 30px 15px;
    }

    .sidebar .profile {
      text-align: center;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      color: #adb5bd;
      padding: 10px 15px;
      margin: 5px 0;
      text-decoration: none;
      border-radius: 8px;
    }

    .sidebar a:hover {
      background-color: #495057;
      color: #fff;
    }

    .main-content {
      margin-left: 250px;
      padding: 40px 30px;
    }

    h2 {
      font-weight: bold;
      margin-bottom: 30px;
      text-align: center;
    }

    table {
      background: #fff;
    }

    thead {
      background-color: #007bff;
      color: #fff;
    }

    .table td, .table th {
      vertical-align: middle;
      text-align: center;
    }

    .not-found {
      text-align: center;
      margin-top: 100px;
    }

    .not-found h1 {
      font-size: 80px;
      color: #ccc;
    }

    .not-found p {
      font-size: 20px;
      color: #777;
    }

    footer {
      text-align: center;
      margin-top: 60px;
      font-size: 14px;
      color: #888;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <div class="profile">
    <h5><i class="fas fa-user-circle"></i> Beranda</h5>
    <small><?= $_SESSION['username'] ?? 'User'; ?></small>
  </div>
  <a href="profile.php"><i class="fas fa-home"></i> Beranda</a>
  <a href="index.php"><i class="fas fa-chart-pie"></i> Statistik</a>
  <a href="admin.php"><i class="fas fa-users-cog"></i> Data Admin</a>
  <a href="logout.php" onclick="return confirm('Yakin ingin logout?')"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Konten Utama -->
<div class="main-content">
  <h1 class="mb-4">Hasil Penjualan</h1>

  <div class="row mb-5">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h6><i class="fas fa-flag text-primary"></i> Total Negara</h6>
          <h4 class="fw-bold">15 Negara</h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h6><i class="fas fa-chart-bar text-primary"></i> Total Penjualan</h6>
          <h4 class="fw-bold">1.626.090 Unit</h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h6><i class="fas fa-trophy text-primary"></i> Penjualan Tertinggi</h6>
          <h4 class="fw-bold">INDONESIA (274.624 Unit)</h4>
        </div>
      </div>
    </div>
  </div>

  <h2><i class="fas fa-chart-bar"></i> Rekapitulasi Penjualan per Bulan</h2>

  <?php if (mysqli_num_rows($result) > 0): ?>
    <div class="table-responsive mb-5">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>Negara</th>
            <th>Jan</th>
            <th>Feb</th>
            <th>Mar</th>
            <th>Apr</th>
            <th>Mei</th>
            <th>Jun</th>
            <th>Jul</th>
            <th>Agu</th>
            <th>Sep</th>
            <th>Okt</th>
            <th>Nov</th>
            <th>Des</th>
          </tr>
        </thead>
        <tbody>
          <?php mysqli_data_seek($result, 0); while ($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
              <td><?= htmlspecialchars($row['Negara']); ?></td>
              <td><?= number_format($row['jan']); ?></td>
              <td><?= number_format($row['feb']); ?></td>
              <td><?= number_format($row['mar']); ?></td>
              <td><?= number_format($row['apr']); ?></td>
              <td><?= number_format($row['mei']); ?></td>
              <td><?= number_format($row['jun']); ?></td>
              <td><?= number_format($row['jul']); ?></td>
              <td><?= number_format($row['agu']); ?></td>
              <td><?= number_format($row['sep']); ?></td>
              <td><?= number_format($row['okt']); ?></td>
              <td><?= number_format($row['nov']); ?></td>
              <td><?= number_format($row['des']); ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <!-- Diagram Lingkaran -->
    <h2><i class="fas fa-chart-pie"></i> Diagram Penjualan per Bulan (Jan - Jun)</h2>
    <div class="row mb-5">
      <div class="col-md-6">
        <canvas id="prodChart"></canvas>
      </div>
      <div class="col-md-6">
        <canvas id="salesChart"></canvas>
      </div>
    </div>
  <?php else: ?>
    <div class="not-found">
      <h1>404</h1>
      <p>Data penjualan belum tersedia.</p>
    </div>
  <?php endif; ?>
</div>

<footer>
  &copy; <?= date('Y'); ?> Aplikasi Penjualan. All rights reserved.
</footer>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
const prodData = <?= json_encode(array_values($prod_result)); ?>;
const salesData = <?= json_encode(array_values($sales_result)); ?>;

const configChart = (ctxId, label, data, color) => {
  new Chart(document.getElementById(ctxId), {
    type: 'pie',
    data: {
      labels: bulan,
      datasets: [{
        label: label,
        data: data,
        backgroundColor: [
          '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'
        ]
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'bottom' },
        title: { display: true, text: label }
      }
    }
  });
};

configChart('prodChart', 'Prod Result per Bulan', prodData);
configChart('salesChart', 'Sales Result per Bulan', salesData);
</script>

</body>
</html>
