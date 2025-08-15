<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = $_POST['nama_lengkap'];
  $kebutuhan = $_POST['kebutuhan_kulkas'];

  $query = "INSERT INTO data_pengguna (nama_lengkap, kebutuhan_kulkas) VALUES ('$nama', '$kebutuhan')";
  if ($conn->query($query)) {
    header("Location: index.php?pesan=berhasil");
    exit();
  } else {
    echo "Gagal menambah data: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
  <h2>Tambah Data Pengguna</h2>
  <form method="POST" action="">
    <div class="mb-3">
      <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
      <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
    </div>
    <div class="mb-3">
      <label for="kebutuhan_kulkas" class="form-label">Kebutuhan Kulkas</label>
      <input type="text" class="form-control" id="kebutuhan_kulkas" name="kebutuhan_kulkas" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>
</body>
</html>
