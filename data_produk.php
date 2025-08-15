<?php
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT SUM(jumlah_produksi) AS total_produksi, SUM(jumlah_penjualan) AS total_penjualan FROM data_produk");
$data = mysqli_fetch_assoc($query);
?>

<h3>Rekapitulasi</h3>
<p>Total Produksi: <?= $data['total_produksi'] ?></p>
<p>Total Penjualan: <?= $data['total_penjualan'] ?></p>
