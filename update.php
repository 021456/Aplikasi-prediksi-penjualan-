<?php
include 'koneksi.php';
$id = $_POST['id'];
$negara = $_POST['negara'];
$tahun_bulan = $_POST['tahun_bulan'];
$hasil_produksi = $_POST['hasil_produksi'];
$hasil_penjualan = $_POST['hasil_penjualan'];

$query = "UPDATE data_produksi SET 
            negara='$negara', 
            tahun_bulan='$tahun_bulan', 
            hasil_produksi=$hasil_produksi, 
            hasil_penjualan=$hasil_penjualan 
          WHERE id=$id";
$conn->query($query);

header("Location: index.php");
?>
