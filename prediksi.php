<?php
include 'koneksi.php';
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil daftar produk untuk dropdown
$produkList = mysqli_query($conn, "SELECT id_produk, nama_produk FROM produk");
if (!$produkList) {
    die("Query error: " . mysqli_error($conn));
}

// Proses simpan data baru
if (isset($_POST['simpan'])) {
    $produk = mysqli_real_escape_string($conn, $_POST['produk']);
    $periode = mysqli_real_escape_string($conn, $_POST['periode']);
    $nilai_prediksi = mysqli_real_escape_string($conn, $_POST['nilai_prediksi']);

    $query = "INSERT INTO prediksi (id_produk, periode, nilai_prediksi) 
              VALUES ('$produk', '$periode', '$nilai_prediksi')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil disimpan!'); window.location='';</script> - prediksi.php:23";
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan data: - prediksi.php:26" . mysqli_error($conn) . "');</script>";
    }
}

// Ambil data prediksi
$result = mysqli_query($conn, "SELECT p.id_prediksi, pr.nama_produk AS produk, p.periode, p.nilai_prediksi
                               FROM prediksi p 
                               JOIN produk pr ON p.id_produk = pr.id_produk
                               ORDER BY p.periode ASC");
$prediksiData = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Prediksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: linear-gradient(135deg, #e0f7fa, #e1bee7); font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 240px; height: 100vh; position: fixed; background: linear-gradient(180deg, #343a40, #212529); color: white; padding-top: 20px; box-shadow: 4px 0px 10px rgba(0,0,0,0.3); }
        .sidebar a { display: flex; align-items: center; gap: 10px; color: white; padding: 12px 20px; text-decoration: none; transition: 0.3s; border-radius: 8px; margin: 4px 10px; }
        .sidebar a:hover { background: rgba(255, 255, 255, 0.1); transform: translateX(5px); }
        .content { margin-left: 260px; padding: 20px; }
        .card { border: none; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); background: rgba(255,255,255,0.8); backdrop-filter: blur(8px); }
        .table thead { background: #6c63ff; color: white; }
        .btn { border-radius: 20px; }
        .chart-container { height: 400px; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar d-none d-md-block">
    <a href="profile.php"><i class="fas fa-home"></i> Startseite</a>
    <a href="admin.php"><i class="fas fa-database"></i> Daten</a>
    <a href="produk.php"><i class="fas fa-box"></i> Data Produk</a>
    <a href="prediksi.php" style="background: #6c63ff;"><i class="fas fa-chart-line"></i> Data Prediksi</a>
    <hr style="border-color: rgba(255,255,255,0.2);">
    <a href="logout.php" onclick="return confirm('Yakin ingin logout?')"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Konten -->
<div class="content">
    <h2 class="mb-4 fw-bold text-dark">📊 Data Prediksi Penjualan</h2>

    <!-- Form Tambah Data -->
    <div class="card mb-4">
        <div class="card-header text-white fw-bold" style="background: linear-gradient(90deg, #6c63ff, #00bcd4);">
            <i class="fas fa-plus-circle"></i> Tambah Prediksi
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Produk</label>
                    <select name="produk" class="form-control" required>
                        <option value="">-- Pilih Produk --</option>
                        <?php mysqli_data_seek($produkList, 0); while($p = mysqli_fetch_assoc($produkList)): ?>
                            <option value="<?= $p['id_produk'] ?>"><?= htmlspecialchars($p['nama_produk']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                  <div class="mb-3">
                   <label class="form-label">Periode</label>
                   <input type="month" name="periode" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nilai Prediksi</label>
                    <input type="number" step="0.01" name="nilai_prediksi" class="form-control" placeholder="Masukkan nilai prediksi..." required>
                </div>
                <button type="submit" name="simpan" class="btn btn-success px-4"><i class="fas fa-save"></i> Simpan Data</button>
            </form>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white fw-bold"><i class="fas fa-table"></i> Tabel Prediksi</div>
        <div class="card-body">
            <table class="table table-hover table-bordered align-middle text-center">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Periode</th>
                        <th>Nilai Prediksi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prediksiData as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['produk']) ?></td>
                            <td><?= htmlspecialchars($row['periode']) ?></td>
                            <td><?= htmlspecialchars($row['nilai_prediksi']) ?></td>
                            <td>
                                <a href="edit_prediksi.php?id=<?= $row['id_prediksi'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="hapus_prediksi.php?id=<?= $row['id_prediksi'] ?>" onclick="return confirm('Hapus data ini?')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Chart -->
    <div class="card">
        <div class="card-header bg-info text-white fw-bold"><i class="fas fa-chart-area"></i> Grafik Prediksi</div>
        <div class="card-body chart-container">
            <canvas id="chartPrediksi"></canvas>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('chartPrediksi').getContext('2d');
const gradient = ctx.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, 'rgba(108,99,255,0.7)');
gradient.addColorStop(1, 'rgba(0,188,212,0.2)');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode(array_column($prediksiData, 'periode')) ?>,
        datasets: [{
            label: 'Nilai Prediksi',
            data: <?= json_encode(array_column($prediksiData, 'nilai_prediksi')) ?>,
            borderColor: '#6c63ff',
            backgroundColor: gradient,
            tension: 0.3,
            fill: true,
            pointBackgroundColor: '#00bcd4',
            pointBorderColor: '#fff',
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { labels: { font: { size: 14 } } }
        }
    }
});
</script>

</body>
</html>
