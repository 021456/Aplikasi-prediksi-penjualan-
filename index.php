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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #edeef0ff;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: #1e3a8a;
            color: #fff;
            position: fixed;
            padding: 30px 20px;
            overflow-y: auto;
        }

        .sidebar h5 {
            margin-bottom: 20px;
            text-align: center;
        }

        .sidebar a {
            color: #e0e0e0;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            display: block;
            transition: 0.2s;
            margin-bottom: 10px;
        }

        .sidebar a:hover {
            background-color: #334155;
            color: #fff;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        .content {
            margin-left: 240px;
            padding: 40px 30px;
        }

        .card-penjualan {
            background: linear-gradient(135deg, #0d6efd, #4f9dff);
            border: none;
            border-radius: 15px;
            color: #fff;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .card-penjualan:hover {
            transform: translateY(-5px);
        }

        .btn-light-custom {
            background: #fff;
            color: #0d6efd;
            font-weight: 500;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: 0.3s ease-in-out;
        }

        .btn-light-custom:hover {
            background: #ebd46eff;
            transform: scale(1.05);
        }

        footer {
            margin-top: 60px;
            text-align: center;
            font-size: 0.9rem;
            color: #777;
        }

        .sidebar .accordion-button {
            color: #e0e0e0;
            background-color: transparent;
            text-align: left;
            padding: 10px 15px;
            border-radius: 8px;
            border: none;
            box-shadow: none;
        }

        .sidebar .accordion-button:hover {
            background-color: #334155;
            color: #fff;
        }

        .sidebar .accordion-button:not(.collapsed) {
            background-color: #334155;
            color: #fff;
        }

        .sidebar .accordion-body {
            padding: 0;
            background-color: transparent;
        }
        
        .sidebar .accordion-body a {
            padding-left: 45px;
            font-size: 0.9rem;
        }

        .sidebar .accordion-item {
            background-color: transparent;
            border: none;
        }
        .sidebar .accordion-item a:hover {
          background-color: #4b5563;
        }

        .sidebar .accordion-button:not(.collapsed)::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23fff'%3e%3cpath fill-rule='evenodd' d='M7.646 4.646a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 5.707V11.5a.5.5 0 0 1-1 0V5.707L5.354 8.354a.5.5 0 1 1-.708-.708l3-3z'/%3e%3c/svg%3e");
        }
        .sidebar .accordion-button::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23fff'%3e%3cpath fill-rule='evenodd' d='M4.646 7.646a.5.5 0 0 1 .708 0L8 10.293l2.646-2.647a.5.5 0 0 1 .708.708l-3 3a.5.5 0 0 1-.708 0l-3-3a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            .content {
                margin: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-light bg-white shadow-sm px-4 d-flex justify-content-between align-items-center">
    <button class="btn d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
        <i class="fas fa-bars fa-lg text-primary"></i>
    </button>
    <div class="d-flex align-items-center">
        <span class="navbar-text me-2 fw-bold text-primary">PrediSale</span>
        <img src="assets/img/logo.png" alt="Logo" style="height: 36px;">
    </div>
</nav>

<!-- Sidebar Desktop -->
<div class="sidebar d-none d-md-block">
    <h5><i class="fas fa-user-circle me-2"></i><?= htmlspecialchars($username); ?></h5>
    <a href="profile.php"><i class="fas fa-home me-2"></i> Startseite</a>
    
    <!-- Menu Daten -->
    <div class="accordion" id="accordionDaten">
      <div class="accordion-item">
        <h2 class="accordion-header" id="headingDaten">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDaten" aria-expanded="false" aria-controls="collapseDaten">
            <i class="fas fa-database me-2"></i> Daten
          </button>
        </h2>
        <div id="collapseDaten" class="accordion-collapse collapse" aria-labelledby="headingDaten" data-bs-parent="#accordionDaten">
          <div class="accordion-body">
            <a href="produk.php"><i class="far fa-circle me-2"></i> Data Produk</a>
            <a href="prediksi.php"><i class="far fa-circle me-2"></i> Data Prediksi</a>
          </div>
        </div>
      </div>
    </div>

    <a href="logout.php" onclick="return confirm('Yakin ingin logout?')" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i> Abmelden</a>
</div>

<!-- Sidebar Mobile -->
<div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Startseite</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <a href="profile.php" class="d-block mb-2"><i class="fas fa-home me-2"></i> Startseite</a>
        
        <!-- Menu Daten Mobile -->
        <div class="accordion" id="accordionDatenMobile">
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingDatenMobile">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDatenMobile" aria-expanded="false" aria-controls="collapseDatenMobile">
                <i class="fas fa-database me-2"></i> Daten
              </button>
            </h2>
            <div id="collapseDatenMobile" class="accordion-collapse collapse" aria-labelledby="headingDatenMobile" data-bs-parent="#accordionDatenMobile">
              <div class="accordion-body">
                <a href="produk.php"><i class="far fa-circle me-2"></i> Data Produk</a>
                <a href="prediksi.php"><i class="far fa-circle me-2"></i> Data Prediksi</a>
              </div>
            </div>
          </div>
        </div>
        
        <a href="logout.php" class="text-danger d-block"><i class="fas fa-sign-out-alt me-2"></i> Abmelden</a>
    </div>
</div>

<!-- Konten -->
<div class="content">
    <div class="container">
        <h2 class="text-primary fw-semibold mb-4">📈 Statistik Penjualan Produk</h2>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card-penjualan">
                    <h5><i class="fas fa-database me-2"></i> Verkaufdaten</h5>
                    <p>Kelola data penjualan produk LG secara sistematis dan akurat.</p>
                    <a href="penjualan.php" class="btn btn-light-custom">Daten anzeigen</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card bg-success text-white h-100 shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-chart-pie me-2"></i> Statistisches Diagramm</h5>
                        <p class="card-text">Visualisasi prediksi dan performa penjualan secara real-time.</p>
                        <a href="dashboard.php" class="btn btn-light">Diagramm anzeigen</a>
                    </div>
                </div>
            </div>
        </div>

        <footer class="mt-5">
            &copy; <?= date("Y"); ?> Verkaufssystem PT LGEIN. Alle Rechte vorbehalten.
        </footer>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
