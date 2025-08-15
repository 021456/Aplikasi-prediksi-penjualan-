<!-- edit.php -->
<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM data_pengguna WHERE id = $id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-4">
    <h3 class="mb-4">Edit Data Pengguna</h3>
    <form method="POST">
      <div class="mb-3">
        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="form-control" value="<?= $data['nama_lengkap'] ?>" required>
      </div>
      <div class="mb-3">
        <label>Kebutuhan Kulkas</label>
        <input type="text" name="kebutuhan_kulkas" class="form-control" value="<?= $data['kebutuhan_kulkas'] ?>" required>
      </div>
      <button type="submit" class="btn btn-warning">Update</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $nama = $_POST['nama_lengkap'];
      $kebutuhan = $_POST['kebutuhan_kulkas'];
      $conn->query("UPDATE data_pengguna SET nama_lengkap='$nama', kebutuhan_kulkas='$kebutuhan' WHERE id=$id");
      echo "<script>window.location='index.php';</script>";
    }
    ?>
  </div>
</body>
</html>
