<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $produk = $_POST['produk'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    $query = "UPDATE data_penjualan 
              SET nama='$nama', produk='$produk', jumlah='$jumlah', tanggal='$tanggal' 
              WHERE id=$id";

    if (mysqli_query($conn, $query)) {
        header("Location: data_penjualan.php?status=update_sukses");
    } else {
        echo "Gagal mengedit data: - proses_edit 2.php:18" . mysqli_error($conn);
    }
}
?>
