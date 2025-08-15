<?php
session_start();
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
$username = $_SESSION['username'] ?? 'Admin';

// Koneksi Database
$conn = new mysqli("localhost", "root", "", "app_penjualan");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql_produk = "SELECT * FROM produk";
$result_produk = $conn->query($sql_produk);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
.sidebar { width: 240px; height: 100vh; position: fixed; background: linear-gradient(180deg, #355c7d, #6c5b7b); color: white; padding: 30px 20px; }
.sidebar a { color: #eee; text-decoration: none; display: block; margin: 18px 0; padding: 10px 15px; border-radius: 8px; }
.sidebar a:hover { background-color: rgba(255,255,255,0.1); }
.content { margin-left: 260px; padding: 40px 30px; }
</style>
</head>
<body>
<div class="sidebar">
    <h5><i class="fas fa-user-circle"></i> <?= htmlspecialchars($username); ?></h5>
    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="data_produk.php"><i class="fas fa-box"></i> Data Produk</a>
    <a href="data_penjualan.php"><i class="fas fa-shopping-cart"></i> Data Penjualan</a>
    <a href="data_prediksi.php"><i class="fas fa-chart-line"></i> Data Prediksi</a>
    <a href="logout.php" onclick="return confirm('Yakin ingin logout?')"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>
<div class="content">
    <h3>Data Produk</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID Produk</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result_produk->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id_produk'] ?></td>
                <td><?= $row['nama_produk'] ?></td>
                <td><?= $row['kategori'] ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
<?php $conn->close(); ?>
