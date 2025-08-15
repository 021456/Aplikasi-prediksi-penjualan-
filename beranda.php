<?php
include 'koneksi.php';

// Ambil data ringkasan terakhir
$query = "SELECT * FROM ringkasan_beranda ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Fallback jika kosong
if (!$data) {
    $data = [
        'total_negara' => 15,
        'total_penjualan' => 1626090,
        'negara_tertinggi' => 'INDONESIA',
        'penjualan_tertinggi' => 274624,
        'negara_terendah' => 'SINGAPORE',
        'penjualan_terendah' => 12600,
        'negara_sedang' => 'USA',
        'penjualan_sedang' => 190416
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda - Aplikasi Penjualan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Font Awesome -->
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
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar .profile {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar .profile h5 {
            margin-bottom: 5px;
        }

        .sidebar a {
            display: block;
            color: #adb5bd;
            padding: 10px 15px;
            margin: 5px 0;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background-color: #495057;
            color: #fff;
        }

        .sidebar i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 250px;
            padding: 40px 30px;
        }

        .main-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 30px;
        }

        .dashboard-card {
            border: none;
            border-radius: 12px;
            padding: 25px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease-in-out;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .dashboard-card h5 {
            font-size: 18px;
            color: #555;
            margin-bottom: 15px;
        }

        .dashboard-card .icon {
            font-size: 20px;
            color: #4e73df;
        }

        footer {
            text-align: center;
            margin-top: 60px;
            font-size: 14px;
            color: #888;
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .main-content {
                margin: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<!-- Toggle Button -->
<div class="d-flex justify-content-end p-3 bg-light d-md-none">
  <button class="btn btn-outline-dark" id="toggleSidebar">
    <i class="fas fa-bars"></i>
  </button>
</div>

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
<div class="d-flex">
  <nav class="bg-dark text-white p-3 flex-column" style="width: 220px; min-height: 100vh;">
    <h5 class="text-white mb-4"><i class="fas fa-user-circle me-2"></i><?= htmlspecialchars($username); ?></h5>
    <a href="profile.php" class="text-white mb-2 d-block"><i class="fas fa-home me-2"></i>Beranda</a>
    <a href="admin.php" class="text-white mb-2 d-block"><i class="fas fa-database me-2"></i>Data</a>
    <a href="index.php" class="text-white mb-2 d-block"><i class="fas fa-chart-pie me-2"></i>Statistik</a>
    <a href="logout.php" onclick="return confirm('Yakin ingin logout?')" class="text-danger d-block"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
  </nav>

<!-- Konten Utama -->
<div class="main-content">
    <h1 class="main-title">Hasil Penjualan</h1>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="dashboard-card">
                <h5><i class="fas fa-flag icon"></i> Total Negara</h5>
                <p class="fs-4 fw-bold"><?= number_format($data['total_negara'], 0, ',', '.'); ?> Negara</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card">
                <h5><i class="fas fa-chart-bar icon"></i> Total Penjualan</h5>
                <p class="fs-4 fw-bold"><?= number_format($data['total_penjualan'], 0, ',', '.'); ?> Unit</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card">
                <h5><i class="fas fa-trophy icon"></i> Penjualan Tertinggi</h5>
                <p class="fs-4 fw-bold"><?= $data['negara_tertinggi']; ?> (<?= number_format($data['penjualan_tertinggi'], 0, ',', '.'); ?> Unit)</p>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    &copy; <?= date('Y'); ?> Aplikasi Penjualan. All rights reserved.
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const toggleBtn = document.getElementById('toggleSidebar');
  const sidebar = document.getElementById('sidebarMenu');

  toggleBtn.addEventListener('click', function () {
    sidebar.style.display = sidebar.style.display === 'block' ? 'none' : 'block';
  });

  // Agar sidebar tampil kembali saat resize ke desktop
  window.addEventListener('resize', function () {
    if (window.innerWidth >= 768) {
      sidebar.style.display = 'block';
    }
  });
</script>

</body>
</html>
