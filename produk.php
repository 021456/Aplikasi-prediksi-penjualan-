<?php
// Baris pertama file Anda. session_start() harus dipanggil di awal script.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Timeout session (30 menit)
$timeout = 1800;
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=true");
    exit;
}
$_SESSION['last_activity'] = time(); // Update waktu aktivitas terakhir

// Periksa apakah pengguna sudah login, jika tidak, arahkan kembali ke halaman login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Koneksi ke database (Pastikan file 'koneksi.php' sudah berisi detail koneksi yang benar)
require 'koneksi.php';

// Inisialisasi variabel untuk status pesan
$message = '';
$message_type = '';

// --- Logika Tambah Data Produk ---
if (isset($_POST['tambah'])) {
    $nama_produk = $_POST['nama_produk'];
    $kategori = $_POST['kategori'];
    
    $stmt = $conn->prepare("INSERT INTO produk (nama_produk, kategori) VALUES (?, ?)");
    $stmt->bind_param("ss", $nama_produk, $kategori);
    
    if ($stmt->execute()) {
        $message = "Data produk berhasil ditambahkan!";
        $message_type = "success";
    } else {
        $message = "Gagal menambahkan data produk: " . $stmt->error;
        $message_type = "error";
    }
    $stmt->close();
}

// --- Logika Hapus Data Produk ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    $stmt = $conn->prepare("DELETE FROM produk WHERE id_produk = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Data produk berhasil dihapus!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Gagal menghapus data produk: " . $stmt->error;
        $_SESSION['message_type'] = "error";
    }
    $stmt->close();
    header("Location: produk.php");
    exit();
}

// --- Logika Edit Data Produk ---
if (isset($_POST['edit'])) {
    $id = $_POST['id_produk'];
    $nama_produk = $_POST['nama_produk'];
    $kategori = $_POST['kategori'];

    $stmt = $conn->prepare("UPDATE produk SET nama_produk = ?, kategori = ? WHERE id_produk = ?");
    $stmt->bind_param("ssi", $nama_produk, $kategori, $id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Data produk berhasil diubah!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Gagal mengubah data produk: " . $stmt->error;
        $_SESSION['message_type'] = "error";
    }
    $stmt->close();
    header("Location: produk.php");
    exit();
}

// Ambil pesan dari session jika ada (untuk hapus dan edit)
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'];
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// --- Ambil data produk untuk ditampilkan di tabel ---
$result = $conn->query("SELECT * FROM produk ORDER BY id_produk DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk</title>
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
                        secondary: '#5e7e9e',
                        light: '#eef2ff',
                        dark: '#212529',
                    },
                }
            }
        }
    </script>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap JS (untuk modal, pastikan Anda juga menyertakan CSS Bootstrap) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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
        .responsive-table thead {
            display: table-header-group;
        }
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
                color: #6c757d;
                text-align: left;
            }
        }

        /* CSS untuk menu collapsible */
        .submenu {
            max-height: 0;
        }
        .menu-collapsible.is-open .submenu {
            max-height: 500px; 
        }
        .menu-collapsible.is-open .toggle-icon {
            transform: rotate(180deg);
        }
    </style>
</head>
<body class="font-sans">

<!-- Sidebar -->
<div class="sidebar text-white shadow-xl flex flex-col" id="sidebar">
    <h5 class="text-xl font-bold mb-8">
        <i class="fas fa-chart-bar me-2"></i>PrediSale
    </h5>
    
    <div class="flex flex-col space-y-2 flex-grow">
        <a href="profile.php" class="flex items-center p-3 text-gray-300 hover:bg-secondary rounded-lg transition-colors duration-200">
            <i class="fas fa-home me-2"></i>
            Startseite
        </a>
        
        <!-- Menu Collapsible untuk 'Daten' -->
        <div class="menu-collapsible" id="collapsible-daten">
            <button class="menu-header flex items-center p-3 text-white bg-secondary rounded-lg w-full justify-between">
                <div>
                    <i class="fas fa-database me-2"></i>
                    Daten
                </div>
                <i class="fas fa-chevron-down toggle-icon transition-transform duration-200"></i>
            </button>
            <div class="submenu mt-2 overflow-hidden transition-all duration-300 ease-in-out">
                <a href="produk.php" class="flex items-center p-3 ps-8 text-white bg-secondary rounded-lg transition-colors duration-200">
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

<!-- Hamburger icon untuk mobile -->
<button id="sidebar-toggle" class="fixed top-4 left-4 z-50 p-2 bg-secondary text-white rounded-md md:hidden">
    <i class="fas fa-bars"></i>
</button>

<!-- Main Content -->
<div class="main-content min-h-screen p-6 md:p-10">
    <h3 class="text-2xl md:text-3xl font-semibold text-primary mb-6 border-l-4 border-primary pl-4">
        <i class="fas fa-box-open mr-2"></i>
        Manajemen Data Produk
    </h3>

    <?php if ($message): ?>
    <div class="p-4 mb-4 text-sm rounded-lg
        <?php echo ($message_type == 'success - produk.php:270') ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
        <?php echo $message; ?>
    </div>
    <?php endif; ?>

    <!-- Konten -->
<div class="content">
  <h3 class="mb-4 fw-semibold text-dark"><i class="fas fa-chart-column text-primary me-2"></i> Penjualan Produk</h3>

     <div class="d-flex justify-content-end mb-4">
      <a href="prediksi.php" class="btn btn-secondary">
      <i class="fas fa-arrow-left me-2"></i> Zurück
      </a>
     </div>

    <!-- Form Tambah Produk -->
    <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
        <h4 class="text-xl font-semibold text-primary mb-4">Tambah Produk Baru</h4>
        <form method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="col-span-1 md:col-span-1">
                <input type="text" name="nama_produk" class="form-control w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" placeholder="Nama Produk" required>
            </div>
            <div class="col-span-1 md:col-span-1">
                <input type="text" name="kategori" class="form-control w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" placeholder="Kategori" required>
            </div>
            <div class="col-span-1 md:col-span-1">
                <button type="submit" name="tambah" class="btn bg-primary hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg w-full transition-colors">
                    <i class="fas fa-plus mr-2"></i> Tambah
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Data Produk -->
    <div class="overflow-x-auto bg-white rounded-xl shadow-lg">
        <table class="w-full text-sm text-gray-500 text-center responsive-table">
            <thead class="text-xs text-white uppercase bg-secondary">
                <tr>
                    <th scope="col" class="py-3 px-6 rounded-tl-xl">ID</th>
                    <th scope="col" class="py-3 px-6 text-left">Nama Produk</th>
                    <th scope="col" class="py-3 px-6 text-left">Kategori</th>
                    <th scope="col" class="py-3 px-6 rounded-tr-xl">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr class="bg-white hover:bg-gray-50 transition-colors">
                        <td data-label="ID" class="py-4 px-6 font-medium text-gray-900"><?= htmlspecialchars($row['id_produk']) ?></td>
                        <td data-label="Nama Produk" class="py-4 px-6 text-left"><?= htmlspecialchars($row['nama_produk']) ?></td>
                        <td data-label="Kategori" class="py-4 px-6 text-left"><?= htmlspecialchars($row['kategori']) ?></td>
                        <td data-label="Aksi" class="py-4 px-6 flex flex-col md:flex-row justify-center items-center space-y-2 md:space-y-0 md:space-x-2">
                            <button class="btn-edit bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded-lg transition-colors flex items-center" data-bs-toggle="modal" data-bs-target="#modalEdit" data-id="<?= htmlspecialchars($row['id_produk']) ?>" data-nama="<?= htmlspecialchars($row['nama_produk']) ?>" data-kategori="<?= htmlspecialchars($row['kategori']) ?>">
                                <i class="fas fa-edit mr-2"></i> Edit
                            </button>
                            <a href="produk.php?hapus=<?= htmlspecialchars($row['id_produk']) ?>" 
                               class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded-lg transition-colors flex items-center"
                               onclick="return confirm('Yakin hapus data ini?')">
                                <i class="fas fa-trash mr-2"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="py-4 px-6 text-center">Tidak ada data produk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Edit Data -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-xl">
            <form id="formEdit" action="produk.php" method="POST">
                <input type="hidden" name="edit" value="1">
                <input type="hidden" name="id_produk" id="editId">
                <div class="modal-header bg-yellow-500 text-white rounded-t-xl">
                    <h5 class="modal-title font-semibold" id="modalEditLabel">Edit Data Produk</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-6">
                    <div class="mb-4">
                        <label for="editNamaProduk" class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                        <input type="text" name="nama_produk" id="editNamaProduk" class="form-control w-full rounded-md border-gray-300 shadow-sm focus:border-yellow-500 focus:ring-yellow-500" required>
                    </div>
                    <div class="mb-4">
                        <label for="editKategori" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <input type="text" name="kategori" id="editKategori" class="form-control w-full rounded-md border-gray-300 shadow-sm focus:border-yellow-500 focus:ring-yellow-500" required>
                    </div>
                </div>
                <div class="modal-footer flex justify-end p-4 bg-gray-50 rounded-b-xl">
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded-lg transition-colors mr-2">Simpan Perubahan</button>
                    <button type="button" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg transition-colors" data-bs-dismiss="modal">Tutup</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Logika untuk menu collapsible "Daten"
        const collapsibleMenu = document.getElementById('collapsible-daten');
        const menuHeader = collapsibleMenu.querySelector('.menu-header');
        menuHeader.addEventListener('click', function() {
            collapsibleMenu.classList.toggle('is-open');
        });

        // Logika untuk mengisi data ke dalam modal edit saat tombol edit diklik
        const editModalEl = document.getElementById('modalEdit');
        if (editModalEl) {
            editModalEl.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                const nama = button.getAttribute('data-nama');
                const kategori = button.getAttribute('data-kategori');

                const modalTitle = editModalEl.querySelector('.modal-title');
                const modalBodyInputId = editModalEl.querySelector('#editId');
                const modalBodyInputNama = editModalEl.querySelector('#editNamaProduk');
                const modalBodyInputKategori = editModalEl.querySelector('#editKategori');

                modalTitle.textContent = 'Edit Data Produk';
                modalBodyInputId.value = id;
                modalBodyInputNama.value = nama;
                modalBodyInputKategori.value = kategori;
            });
        }
        
        // Logika untuk toggle sidebar mobile
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });
        }
    });
</script>

</body>
</html>
