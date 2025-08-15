<?php

$timeout = 1800; // 30 menit

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=true");
    exit;
}
$_SESSION['last_activity'] = time();

session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
$username = $_SESSION['username'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | Sistem Penjualan</title>
  <link rel="icon" href="assets/img/logo.png" type="image/png">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- Bootstrap & Icon -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
    }

    .sidebar {
      width: 240px;
      height: 100vh;
      position: fixed;
      background: linear-gradient(180deg, #355c7d, #6c5b7b);
      color: white;
      padding: 30px 20px;
      box-shadow: 2px 0 12px rgba(240, 191, 191, 0.1);
    }

    .sidebar h5 {
      font-weight: 600;
    }

    .sidebar a {
      color: #eee;
      text-decoration: none;
      display: block;
      margin: 18px 0;
      transition: 0.3s;
      padding: 10px 15px;
      border-radius: 8px;
    }

    .sidebar a:hover {
      background-color: rgba(92, 39, 39, 0.1);
      color: #fff;
    }

    .sidebar i {
      margin-right: 10px;
    }

    .content {
      margin-left: 260px;
      padding: 40px 30px;
    }

    .chart-container {
      padding: 30px;
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
      margin-bottom: 40px;
    }

    .btn-primary {
      background: linear-gradient(45deg, #355c7d, #6c5b7b);
      border: none;
    }

    .btn-primary:hover {
      opacity: 0.9;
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

<!-- Navbar -->
<nav class="navbar navbar-light bg-white shadow-sm px-4 d-flex justify-content-between align-items-center">
  <div class="d-flex align-items-center">
    <button class="btn d-md-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
      <i class="fas fa-bars fa-lg text-primary"></i>
    </button>
    <a class="navbar-brand d-flex align-items-center mb-0 h1" href="#">
      <img src="assets/img/logo.png" alt="Logo" style="height: 36px;" class="me-2">
      <strong class="text-primary">PrediSale</strong>
    </a>
  </div>
</nav>

<!-- Sidebar -->
<div class="sidebar">
  <div class="profile mb-4">
    <h5><i class="fas fa-user-circle"></i> <?= htmlspecialchars($username); ?></h5>
  </div>
  <a href="profile.php"><i class="fas fa-home me-2"></i> Startseite</a>
  <a href="admin.php"><i class="fas fa-database"></i> Daten</a>
  <a href="produk.php"><i class="fas fa-box-open"></i> Produk</a>
  <a href="index.php"><i class="fas fa-chart-pie"></i> Statistik</a>
  <a href="prediksi.php"><i class="fas fa-chart-line"></i> Prediksi</a>
  <a href="logout.php" onclick="return confirm('Yakin ingin logout?')"><i class="fas fa-sign-out-alt"></i> Abmelden</a>
</div>

<!-- Sidebar Mobile -->
<div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Startseite</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <a href="profile.php" class="d-block mb-2"><i class="fas fa-home me-2"></i> Startseite</a>
    <a href="admin.php" class="d-block mb-2"><i class="fas fa-database me-2"></i> Daten</a>
    <a href="index.php" class="d-block mb-2"><i class="fas fa-chart-pie me-2"></i> Statistik</a>
    <a href="logout.php" class="text-danger d-block"><i class="fas fa-sign-out-alt me-2"></i> Abmelden</a>
  </div>
</div>

<!-- Konten -->
<div class="content">
  <h3 class="mb-4 fw-semibold text-dark"><i class="fas fa-chart-column text-primary me-2"></i> Grafik Penjualan Produk</h3>

  <div class="d-flex justify-content-end mb-4">
  <a href="index.php" class="btn btn-secondary">
    <i class="fas fa-arrow-left me-2"></i> Zurück
  </a>
</div>

  <div class="chart-container">
    <canvas id="grafikNegara" height="100"></canvas>
  </div>

  <div class="text-center mt-3">
    <h6 class="fw-bold text-dark">Total Penjualan: <span id="totalPenjualan"></span> Unit</h6>
  </div>

  <h4 class="mb-3 fw-semibold text-dark"><i class="fas fa-chart-pie text-success me-2"></i> Diagram Produksi Penjualan</h4>
  <div class="chart-container">
    <canvas id="pieProduksi" height="100"></canvas>
  </div>

  <div class="text-center mt-3">
    <h6 class="fw-bold text-success">Total Produksi: <span id="totalProduksi">773.577</span> Unit</h6>
  </div>
</div>

<!-- Chart.js Script -->
<script>
  const labelsNegara = ['ARAB SAUDI', 'AUSTRALIA', 'BRASIL', 'EUROPE', 'KOREA', 'LOCAL', 'MALAYSIA', 'NIGERIA', 'PANAMA', 'PHILIPPINE', 'SINGAPORE', 'TAIWAN', 'THAILAND', 'USA', 'VIETNAM'];
  const dataProduksi = [7398, 24855, 46384, 16188, 69041, 269649, 13660, 23353, 40457, 44063, 3476, 11432, 67469, 106165, 31066];
  const dataPenjualan = [7995, 23783, 45487, 16388, 66528, 267868, 14108, 22592, 34180, 43516, 3474, 12984, 65122, 187256, 30366];

  const warnaChart = [
    '#6c5b7b', '#355c7d', '#6c5b7b', '#355c7d', '#6c5b7b', '#355c7d',
    '#6c5b7b', '#355c7d', '#6c5b7b', '#355c7d', '#6c5b7b', '#355c7d',
    '#6c5b7b', '#355c7d', '#6c5b7b'
  ];

 // Bar Chart
new Chart(document.getElementById('grafikNegara').getContext('2d'), {
  type: 'bar',
  data: {
    labels: labelsNegara,
    datasets: [{
      label: 'Penjualan Produk (Unit)',
      data: dataPenjualan,
      backgroundColor: warnaChart,
      borderColor: 'rgba(255, 162, 162, 0.1)',
      borderWidth: 1
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: {
        labels: { font: { size: 14 } }
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        ticks: { stepSize: 5000, font: { size: 10 } }
      },
      x: {
        ticks: { font: { size: 10 }, maxRotation: 45, minRotation: 45 }
      }
    }
  }
});

// Line Chart (Diagram Gelombang)
new Chart(document.getElementById('pieProduksi').getContext('2d'), {
  type: 'line',
  data: {
    labels: labelsNegara,
    datasets: [{
      label: 'Produksi per Negara',
      data: dataProduksi,
      fill: true, // ini yang membuatnya jadi gelombang/area
      backgroundColor: 'rgba(54, 162, 235, 0.2)',
      borderColor: 'rgba(54, 162, 235, 1)',
      tension: 0.4, // buat garis lebih melengkung seperti gelombang
      pointBackgroundColor: 'rgba(54, 162, 235, 1)',
      pointRadius: 4,
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: {
        position: 'top',
        labels: {
          font: { size: 12 }
        }
      },
      title: {
        display: true,
        text: 'Diagram Produksi',
        font: { size: 14 }
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        ticks: {
          callback: function(value) {
            return value.toLocaleString('id-ID');
          }
        }
      },
      x: {
        ticks: {
          font: { size: 10 }
        }
      }
    }
  }
});

// ✅ Hitung dan tampilkan total
const totalProduksi = dataProduksi.reduce((sum, val) => sum + val, 0);
document.getElementById('totalProduksi').innerText = (773577).toLocaleString('id-ID');
const totalPenjualan = dataPenjualan.reduce((sum, val) => sum + val, 0);
document.getElementById('totalPenjualan').innerText = (852522).toLocaleString('id-ID');

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
