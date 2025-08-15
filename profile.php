<?php
session_start();

// Timeout 30 menit
$timeout = 1800;
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=true");
    exit;
}
$_SESSION['last_activity'] = time();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';
$nama = $_SESSION['nama_lengkap'] ?? '';
$username = $_SESSION['username'] ?? 'admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Statistik Penjualan</title>
    <link rel="icon" href="assets/img/logo.png" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6fa;
            font-family: 'Segoe UI', sans-serif;
        }
        /* Sidebar */
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1e3a8a, #3b82f6);
            color: #fff;
            position: fixed;
            padding: 25px 15px;
            overflow-y: auto;
            transition: all 0.3s ease-in-out;
            box-shadow: 2px 0 15px rgba(0,0,0,0.1);
            z-index: 1030;
        }
        .sidebar.hidden {
            margin-left: -240px;
        }
        .sidebar h5 {
            margin-bottom: 25px;
            text-align: center;
            font-weight: bold;
        }
        .sidebar a {
            color: #e0e0e0;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            display: block;
            margin-bottom: 8px;
            transition: background-color 0.2s ease-in-out;
        }
        .sidebar a:hover {
            background-color: rgba(255,255,255,0.15);
            color: #fff;
        }
        .sidebar a i {
            margin-right: 10px;
        }
        /* Content */
        .content {
            margin-left: 240px;
            padding: 30px 20px;
            transition: margin-left 0.3s ease-in-out;
        }
        .content.expanded {
            margin-left: 0;
        }
        /* Navbar */
        .navbar-custom {
            background: #2196f3;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .navbar-custom .btn {
            color: #fff;
        }
        .navbar-custom .btn:hover {
            background-color: rgba(255,255,255,0.1);
        }
        /* Card */
        .card-penjualan {
            background: linear-gradient(135deg, #0d6efd, #4f9dff);
            border: none;
            border-radius: 15px;
            color: #fff;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease-in-out;
        }
        .card-penjualan:hover {
            transform: translateY(-5px);
        }
        .btn-light-custom {
            background: #fff;
            color: #0d6efd, #4f9dff;
            font-weight: 500;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: 0.3s;
        }
        .btn-light-custom:hover {
            background: #ebd46e;
            transform: scale(1.05);
        }
        footer {
            margin-top: 60px;
            text-align: center;
            font-size: 0.9rem;
            color: #777;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-custom px-3 d-flex justify-content-between align-items-center">
    <button class="btn" id="sidebarToggle">
        <i class="fas fa-bars fa-lg"></i>
    </button>
    <div class="d-flex align-items-center">
        <span class="fw-bold me-2 text-white">PrediSale</span>
        <img src="assets/img/logo.png" alt="Logo" style="height: 36px;">
    </div>
</nav>

<!-- Sidebar -->
<div class="sidebar" id="sidebarMenu">
    <h5><i class="fas fa-user-circle me-2"></i><?= htmlspecialchars($username); ?></h5>
    <a href="profile.php"><i class="fas fa-home me-2"></i> Startseite</a>

    <div class="accordion" id="accordionDaten">
        <div class="accordion-item bg-transparent border-0">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed bg-transparent text-light" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapseDaten">
                    <i class="fas fa-database me-2"></i> Daten
                </button>
            </h2>
            <div id="collapseDaten" class="accordion-collapse collapse">
                <div class="accordion-body p-0">
                    <a href="produk.php"><i class="far fa-circle me-2"></i> Data Produk</a>
                    <a href="prediksi.php"><i class="far fa-circle me-2"></i> Data Prediksi</a>
                </div>
            </div>
        </div>
    </div>

    <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">
        <i class="fas fa-sign-out-alt me-2"></i> Logout
    </a>
</div>

<!-- Konten -->
<div class="content" id="mainContent">
    <div class="container">
        <h2 class="text-primary fw-semibold mb-4">📈 Statistik Penjualan Produk</h2>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card-penjualan">
                    <h5><i class="fas fa-database me-2"></i> Data Penjualan</h5>
                    <p>Kelola data penjualan produk LG secara sistematis dan akurat.</p>
                    <a href="penjualan.php" class="btn btn-light-custom">Lihat Data</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card bg-success text-white h-100 shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-chart-pie me-2"></i> Grafik Statistik</h5>
                        <p class="card-text">Visualisasi prediksi dan performa penjualan secara real-time.</p>
                        <a href="dashboard.php" class="btn btn-light">Lihat Grafik</a>
                    </div>
                </div>
            </div>
        </div>

        <footer class="mt-5">
            &copy; <?= date("Y"); ?> Sistem Penjualan PT LGEIN. Semua Hak Dilindungi.
        </footer>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('sidebarToggle').addEventListener('click', function () {
        document.getElementById('sidebarMenu').classList.toggle('hidden');
        document.getElementById('mainContent').classList.toggle('expanded');
    });
</script>
</body>
</html>
