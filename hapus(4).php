<!-- hapus.php -->
<?php
include 'koneksi.php';
$id = $_GET['id'];
$conn->query("DELETE FROM data_penjualan WHERE id=$id");
header("Location: index.php");
?>
