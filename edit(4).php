<!-- edit.php -->
<?php
include 'koneksi.php';
$id = $_GET['id'];
$sql = "SELECT * FROM data_pengguna WHERE id = $id";
$result = $conn->query($sql);
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Pengguna</title>
</head>
<body>
    <h2>Form Edit Data Pengguna</h2>
    <form method="POST" action="proses_edit.php">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <label>Nama Lengkap:</label><br>
        <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap']; ?>" required><br><br>

        <label>Kebutuhan Kulkas:</label><br>
        <select name="kebutuhan_kulkas" required>
            <option value="">-- Pilih --</option>
            <option value="Kulkas 1 Pintu" <?= $data['kebutuhan_kulkas'] == 'Kulkas 1 Pintu' ? 'selected' : '' ?>>Kulkas 1 Pintu</option>
            <option value="Kulkas 2 Pintu" <?= $data['kebutuhan_kulkas'] == 'Kulkas 2 Pintu' ? 'selected' : '' ?>>Kulkas 2 Pintu</option>
        </select><br><br>

        <input type="submit" value="Update">
    </form>
    <br>
    <a href="index.php">Kembali ke Halaman Utama</a>
</body>
</html>
