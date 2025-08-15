<!-- tambah.php -->
<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Pengguna</title>
</head>
<body>
    <h2>Form Tambah Data Pengguna</h2>
    <form method="POST" action="proses_tambah.php">
        <label>Nama Lengkap:</label><br>
        <input type="text" name="nama_lengkap" required><br><br>

        <label>Kebutuhan Kulkas:</label><br>
        <select name="kebutuhan_kulkas" required>
            <option value="">-- Pilih --</option>
            <option value="Kulkas 1 Pintu">Kulkas 1 Pintu</option>
            <option value="Kulkas 2 Pintu">Kulkas 2 Pintu</option>
            <!-- Tambahkan opsi lain sesuai data -->
        </select><br><br>

        <input type="submit" value="Simpan">
    </form>
    <br>
    <a href="index.php">Kembali ke Halaman Utama</a>
</body>
</html>
