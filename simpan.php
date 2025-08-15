<?php
include 'koneksi.php';
$negara = $_POST['negara'];
$tahun_bulan = $_POST['tahun_bulan'];
$hasil_produksi = $_POST['hasil_produksi'];
$hasil_penjualan = $_POST['hasil_penjualan'];

$query = "INSERT INTO data_produksi (negara, tahun_bulan, hasil_produksi, hasil_penjualan)
          VALUES ('$negara', '$tahun_bulan', $hasil_produksi, $hasil_penjualan)";
$conn->query($query);

header("Location: index.php");
?>
