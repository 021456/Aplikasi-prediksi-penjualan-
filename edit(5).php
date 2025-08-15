<?php
include 'koneksi.php';

$id = $_GET['id'] ?? null;
if (!$id) {
  echo "ID tidak ditemukan. - Untitled-2:6";
  exit();
}

$query = "SELECT * FROM data_pengguna WHERE id = $id";
$result = $conn->query($query);
$data = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = $_POST['nama_lengkap'];
  $kebutuhan = $_POST['kebutuhan_kulkas'];

  $update = "UPDATE data_pengguna SET nama_lengkap='$nama', kebutuhan_kulkas='$kebutuhan' WHERE id=$id";
  if ($conn->query($update)) {
    header("Location: index.php?pesan=diupdate");
    exit();
  } else {
    echo "Gagal update: - Untitled-2:23" . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
  <h2>Edit Data Pengguna</h2>
  <form method="POST" action="">
    <div class="mb-3">
      <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
      <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?= $data['nama_lengkap'] ?>" required>
    </div>
    <div class="mb-3">
      <label for="kebutuhan_kulkas" class="form-label">Kebutuhan Kulkas</label>
      <input type="text" class="form-control" id="kebutuhan_kulkas" name="kebutuhan_kulkas" value="<?= $data['kebutuhan_kulkas'] ?>" required>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>
</body>
</html>
