<!-- proses_tambah.php -->
<?php
include 'koneksi.php';

$nama = $_POST['nama_lengkap'];
$kulkas = $_POST['kebutuhan_kulkas'];

$sql = "INSERT INTO data_pengguna (nama_lengkap, kebutuhan_kulkas) VALUES ('$nama', '$kulkas')";
if ($conn->query($sql) === TRUE) {
    header("Location: index.php?pesan=sukses_tambah");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
?>
