<?php

// session_start() harus dipanggil di awal script sebelum ada output HTML.
session_start();

$timeout = 1800; // 30 menit
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=true");
    exit;
}
$_SESSION['last_activity'] = time();

// Koneksi ke database dan otentikasi
require 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['username'];
$level = $_SESSION['level'] ?? '';

// Mengambil data user
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result_user = $stmt->get_result();
$user = $result_user->fetch_assoc();

// Mengambil data penjualan
$query = "SELECT * FROM penjualan ORDER BY id DESC";
$result = mysqli_query($conn, $query);

$bulan = ['Jan','Feb','Mar','Apr','Mei','Jun'];
$total_per_bulan = array_fill_keys(array_map('strtolower', $bulan), 0);

// Menghitung total penjualan per bulan
if ($result) {
    mysqli_data_seek($result, 0);
    while ($row = mysqli_fetch_assoc($result)) {
        foreach ($total_per_bulan as $key => &$val) {
            $val += (int)$row[$key];
        }
    }
}

// Menghitung total produksi dan penjualan secara keseluruhan
// Variabel ini tidak didefinisikan di kode asli, jadi kita akan buat placeholder
$total_produksi = 150000; // Placeholder
$total_penjualan = array_sum($total_per_bulan); // Kalkulasi dari data penjualan
$total_item_penjualan = mysqli_num_rows($result);
$colspan_value = count($bulan) + 3;

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard PrediSale</title>
    <link rel="icon" href="assets/img/logo.png" type="image/png">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#4e73df',
                        light: '#eef2ff',
                        dark: '#212529',
                    },
                }
            }
        }
    </script>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Bootstrap JS (untuk modal) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- PWA Manifest & Service Worker -->
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#4e54c8">
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('service-worker.js');
            });
        }
    </script>

    <style>
        body {
            background: linear-gradient(135deg, #eef2ff, #f9fafe);
        }
        .sidebar {
            width: 250px;
            background: #5e7e9eff;
            min-height: 100vh;
            padding: 30px 20px;
            position: fixed;
            left: 0;
            top: 0;
            transition: transform 0.3s ease-in-out;
            z-index: 50;
        }
        .main-content {
            margin-left: 250px;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
        }
        .info-card {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }
        .scroll-box {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none; /* Firefox */
        }
        .scroll-box::-webkit-scrollbar {
            display: none; /* Chrome, Safari, Opera */
        }
        /* Mobile table styles */
        @media (max-width: 768px) {
            .responsive-table thead {
                display: none;
            }
            .responsive-table tbody tr {
                display: block;
                margin-bottom: 1rem;
                border: 1px solid #dee2e6;
                border-radius: 0.5rem;
                padding: 1rem;
                background-color: white;
            }
            .responsive-table tbody td {
                display: block;
                text-align: right;
                padding-left: 50%;
                position: relative;
                border: none;
                border-bottom: 1px solid #dee2e6;
            }
            .responsive-table tbody td:last-child {
                border-bottom: none;
            }
            .responsive-table tbody td::before {
                content: attr(data-label);
                position: absolute;
                left: 12px;
                width: 45%;
                white-space: nowrap;
                font-weight: 600;
                color: #5c7488ff;
                text-align: left;
            }
        }
        slider {
    width: 200px;
    overflow: hidden;
  }
  .slides {
    display: flex;
    transition: transform 0.3s ease;
  }
  .slide {
    flex: 0 0 200px;
    padding: 10px;
    box-sizing: border-box;
    background: #f0f0f0;
    text-align: center;
  }
  .navigation {
    margin-top: 10px;
    text-align: center;
  }
  .nav-btn {
    cursor: pointer;
    padding: 5px 10px;
    background: #007bff;
    color: white;
    border: none;
    margin: 0 5px;
    border-radius: 3px;
  }
    </style>
</head>
<body class="font-sans">

    

<!-- Sidebar -->
<div class="sidebar text-white shadow-xl flex flex-col" id="sidebar">
    <h5 class="text-xl font-bold mb-8">
        <i class="fas fa-chart-bar me-2"></i>PrediSale
    </h5>
    <div class="flex flex-col space-y-2">
        <a href="profile.php" class="flex items-center p-3 text-gray-300 hover:bg-secondary rounded-lg transition-colors duration-200">
            <i class="fas fa-home me-2"></i>
            Beranda
        </a>
        
        <!-- Menu Collapsible untuk 'Daten' -->
        <div class="menu-collapsible">
            <button class="menu-header flex items-center p-3 text-white bg-secondary rounded-lg w-full justify-between">
                <div>
                    <i class="fas fa-database me-2"></i>
                    Daten
                </div>
                <i class="fas fa-chevron-down toggle-icon transition-transform duration-200"></i>
            </button>
            <div class="submenu mt-2 overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                <a href="produk.php" class="flex items-center p-3 ps-8 text-gray-300 hover:bg-secondary rounded-lg transition-colors duration-200">
                    Data Produk
                </a>
                <a href="prediksi.php" class="flex items-center p-3 ps-8 text-gray-300 hover:bg-secondary rounded-lg transition-colors duration-200">
                    Data Prediksi
                </a>
            </div>
        </div>
        
        <!-- Tombol Logout -->
        <a href="logout.php" onclick="return confirm('Yakin ingin logout?')" class="flex items-center p-3 text-red-300 hover:bg-red-800 rounded-lg transition-colors duration-200 mt-auto">
            <i class="fas fa-sign-out-alt me-2"></i>
            Abmelden
        </a>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const menuHeader = document.querySelector('.menu-header');
        const submenu = document.querySelector('.submenu');
        const toggleIcon = document.querySelector('.toggle-icon');

        if (menuHeader) {
            menuHeader.addEventListener('click', function() {
                // Toggle kelas 'active' pada header dan ikon
                menuHeader.classList.toggle('active');
                toggleIcon.classList.toggle('rotate-180');

                // Menggunakan max-height untuk efek slide-down
                if (submenu.style.maxHeight) {
                    submenu.style.maxHeight = null;
                } else {
                    submenu.style.maxHeight = submenu.scrollHeight + "px";
                }
            });
        }
    });
</script>

<!-- Navbar Mobile -->
<div class="bg-white shadow-sm px-4 py-3 md:hidden flex justify-between items-center">
    <button class="text-primary text-2xl" id="sidebar-toggle">
        <i class="fas fa-bars"></i>
    </button>
    <a href="index.php" class="flex items-center">
        <span class="text-xl font-bold text-primary">PrediSale</span>
    </a>
</div>

<!-- Main Content -->
<div class="main-content min-h-screen p-6 md:p-10">

    <h3 class="text-2xl md:text-3xl font-semibold text-primary mb-6 border-l-4 border-primary pl-4">
        <i class="fas fa-id-badge mr-2"></i>
        Data Pengguna
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        <div class="bg-white p-6 rounded-xl info-card">
            <div class="text-gray-500 text-sm">Perusahaan</div>
            <div class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($user['nama_lengkap'] ?? 'PT. LGEIN'); ?></div>
        </div>
        <div class="bg-white p-6 rounded-xl info-card">
            <div class="text-gray-500 text-sm">Kebutuhan Kulkas</div>
            <div class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($user['kebutuhan_kulkas'] ?? 'R1 & R2'); ?></div>
        </div>
        <div class="bg-white p-6 rounded-xl info-card">
            <div class="text-gray-500 text-sm">Email</div>
            <div class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($user['email'] ?? 'N/A'); ?></div>
        </div>
        <div class="bg-white p-6 rounded-xl info-card">
            <div class="text-gray-500 text-sm">Level Akses</div>
            <div class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($level); ?></div>
        </div>
    </div>
    
    <div class="flex justify-end mb-4">
        <a href="index.php" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-lg transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Zurück
        </a>
    </div>

    <hr class="my-8">

    <div class="flex justify-between items-center mb-6">
        <h4 class="text-xl md:text-2xl font-semibold text-green-600 border-l-4 border-green-600 pl-4">
            <i class="fas fa-chart-line mr-2"></i>
            Data Penjualan
        </h4>
        <button class="bg-primary hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors flex items-center space-x-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus"></i>
            <span>Tambah Data</span>
        </button>
    </div>

    <div class="overflow-x-auto bg-white rounded-xl shadow-lg mb-8">
        <table class="w-full text-sm text-gray-500 text-center responsive-table">
            <thead class="text-xs text-white uppercase bg-primary">
                <tr>
                    <th scope="col" class="py-3 px-6 rounded-tl-xl">ID</th>
                    <th scope="col" class="py-3 px-6 text-left">Negara</th>
                    <?php foreach ($bulan as $b): ?>
                        <th scope="col" class="py-3 px-6"><?= $b; ?></th>
                    <?php endforeach; ?>
                    <th scope="col" class="py-3 px-6 rounded-tr-xl">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php 
                if ($result && mysqli_num_rows($result) > 0) {
                    mysqli_data_seek($result, 0);
                    while ($row = mysqli_fetch_assoc($result)): 
                ?>
                <tr class="bg-white hover:bg-gray-50 transition-colors">
                    <td data-label="ID" class="py-4 px-6 font-medium text-gray-900"><?= htmlspecialchars($row['id']); ?></td>
                    <td data-label="Negara" class="py-4 px-6 text-left"><?= htmlspecialchars($row['negara']); ?></td>
                    <?php foreach ($bulan as $b): $key = strtolower($b); ?>
                        <td data-label="<?= $b; ?>" class="py-4 px-6"><?= number_format($row[$key]); ?></td>
                    <?php endforeach; ?>
                    <td data-label="Aksi" class="py-4 px-6 flex flex-col md:flex-row justify-center items-center space-y-2 md:space-y-0 md:space-x-2">
                        <button type="button" class="btn-edit bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded-lg transition-colors flex items-center" data-bs-toggle="modal" data-bs-target="#modalEdit" data-id="<?= $row['id']; ?>">
                            <i class="fas fa-edit mr-2"></i> Edit
                        </button>
                        <a href="hapus.php?id=<?= $row['id']; ?>" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded-lg transition-colors flex items-center" onclick="return confirm('Yakin ingin menghapus data ini?')">
                            <i class="fas fa-trash mr-2"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php 
                    endwhile; 
                } else {
                    echo "<tr><td colspan='{$colspan_value}' class='py4 px6 textcenter'>Tidak ada data penjualan.</td></tr> - admin.php:364";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Ringkasan dan Diagram Penjualan -->
    <h5 class="text-xl md:text-2xl font-semibold text-gray-800 text-center mb-6">
        <i class="fas fa-chart-pie text-yellow-500 mr-2"></i>
        Diagram Total Penjualan (Januari - Juni 2024)
    </h5>
    
    <div class="flex justify-center mb-8">
        <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-xl">
            <div class="chart-container text-center h-96">
                <canvas id="chartPenjualan"></canvas>
            </div>
            <div class="mt-6 flex flex-col md:flex-row justify-center space-y-2 md:space-y-0 md:space-x-8">
                <h5 class="text-lg font-semibold text-gray-700">
                    <span class="text-primary">🎯 Total Produksi:</span> <span class="font-bold text-primary"><?= number_format(773577); ?></span> unit
                </h5>
                <h5 class="text-lg font-semibold text-gray-700">
                    <span class="text-green-600">📊 Total Penjualan:</span> <span class="font-bold text-green-600"><?= number_format($total_penjualan); ?></span> unit
                </h5>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Logika untuk toggle sidebar mobile
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });
        }
        
        // --- Skrip untuk Chart.js ---
        const ctx = document.getElementById('chartPenjualan');
        const dataPenjualan = <?= json_encode(array_values($total_per_bulan)); ?>;
        const labels = <?= json_encode($bulan); ?>;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Penjualan',
                    data: dataPenjualan,
                    backgroundColor: [
                        '#4e73df', '#5e7e9e', '#4e73df',
                        '#5e7e9e', '#4e73df', '#5e7e9e'
                    ],
                    borderColor: '#fff',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#000',
                            font: {
                                size: 14
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Total Penjualan per Bulan',
                        font: {
                            size: 16
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // --- Logika untuk Modal Edit (via AJAX) ---
        const editModal = new bootstrap.Modal(document.getElementById('modalEdit'));
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');

                // Lakukan fetch data dari server
                fetch(`get_data.php?id=${id}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        // Isi form modal dengan data yang diterima
                        document.getElementById('editId').value = data.id;
                        document.getElementById('editNegara').value = data.negara;
                        
                        const bulanContainer = document.getElementById('editBulanContainer');
                        bulanContainer.innerHTML = ''; // Kosongkan container

                        const bulanList = ['jan', 'feb', 'mar', 'apr', 'mei', 'jun'];
                        bulanList.forEach(bulan => {
                            const value = data[bulan] || 0;
                            const html = `
                                <div class="bulan-box flex-shrink-0 text-center w-24">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">${bulan.charAt(0).toUpperCase() + bulan.slice(1)}</label>
                                    <input type="number" name="penjualan_bulan[${bulan}]" class="form-control w-full rounded-md border-gray-300 shadow-sm focus:border-yellow-500 focus:ring-yellow-500" value="${value}" min="0">
                                </div>
                            `;
                            bulanContainer.innerHTML += html;
                        });
                        
                        editModal.show();
                    })
                    .catch(error => {
                        console.error('Ada masalah dengan operasi fetch:', error);
                        // Tampilkan pesan error ke user jika diperlukan
                    });
            });
        });
    });
  </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
     <script>
      document.addEventListener("DOMContentLoaded", function () {
      const editButtons = document.querySelectorAll(".btn-edit");
      editButtons.forEach(button => {
        button.addEventListener("click", function () {
            document.getElementById("edit_id").value = this.getAttribute("data-id");
            document.getElementById("edit_negara").value = this.getAttribute("data-negara");
            document.getElementById("edit_januari").value = this.getAttribute("data-jan");
            document.getElementById("edit_februari").value = this.getAttribute("data-feb");
            document.getElementById("edit_maret").value = this.getAttribute("data-mar");
            document.getElementById("edit_april").value = this.getAttribute("data-apr");
            document.getElementById("edit_mei").value = this.getAttribute("data-mei");
            document.getElementById("edit_juni").value = this.getAttribute("data-jun");
        });
    });
});

</script>
 </body>
</html>
