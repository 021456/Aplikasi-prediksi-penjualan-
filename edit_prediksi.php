<?php
include 'koneksi.php';

// Pastikan ada parameter ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = intval($_GET['id']);

// Ambil data prediksi berdasarkan ID
$result = mysqli_query($conn, "SELECT * FROM prediksi WHERE id_prediksi = '$id'");
$data   = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan.");
}

// Jika tombol update ditekan
if (isset($_POST['update'])) {
    $id      = intval($_POST['id']);
    $produk  = mysqli_real_escape_string($conn, $_POST['produk']);
    $periode = mysqli_real_escape_string($conn, $_POST['periode']);
    $nilai   = mysqli_real_escape_string($conn, $_POST['nilai_prediksi']);

    $updateQuery = "UPDATE prediksi 
                    SET produk = '$produk', periode = '$periode', nilai_prediksi = '$nilai'
                    WHERE id_prediksi = '$id'";

    if (mysqli_query($conn, $updateQuery)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='prediksi.php';</script> - edit_prediksi.php:31";
        exit;
    } else {
        echo "<script>alert('Gagal memperbarui data: - edit_prediksi.php:34" . mysqli_error($conn) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Prediksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Data Prediksi</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <!-- Hidden input untuk ID -->
                <input type="hidden" name="id" value="<?= htmlspecialchars($data['id_prediksi']) ?>">

                <div class="mb-3">
                    <label class="form-label">Produk</label>
                    <input type="text" name="produk" class="form-control" 
                           value="<?= htmlspecialchars($data['produk'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Periode</label>
                    <input type="text" name="periode" class="form-control" 
                           value="<?= htmlspecialchars($data['periode'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nilai Prediksi</label>
                    <input type="number" step="0.01" name="nilai_prediksi" class="form-control" 
                           value="<?= htmlspecialchars($data['nilai_prediksi'] ?? '') ?>" required>
                </div>
                <button type="submit" name="update" class="btn btn-success">Update</button>
                <a href="prediksi.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
