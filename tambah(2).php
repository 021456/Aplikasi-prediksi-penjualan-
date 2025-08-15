<!-- tambah.php -->
<?php 

session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-4">
    <h3 class="mb-4">Tambah Data Pengguna</h3>
    <form method="POST">
      <div class="mb-3">
        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Kebutuhan Kulkas</label>
        <input type="text" name="kebutuhan_kulkas" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-success">Simpan</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $nama = $_POST['nama_lengkap'];
      $kebutuhan = $_POST['kebutuhan_kulkas'];
      $conn->query("INSERT INTO data_pengguna (nama_lengkap, kebutuhan_kulkas) VALUES ('$nama', '$kebutuhan')");
      echo "<script>window.location='index.php';</script> - tambah(2).php:38";
    }
    ?>
  </div>
</body>
</html>
