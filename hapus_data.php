<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM data_penjualan WHERE id=$id";

    if (mysqli_query($conn, $query)) {
        header("Location: data_penjualan.php?status=hapus_sukses");
    } else {
        echo "Gagal menghapus data: - hapus_data.php:11" . mysqli_error($conn);
    }
}
?>
