<?php
include 'koneksi.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=data_export.csv');

$output = fopen('php://output', 'w');

// Header kolom
fputcsv($output, ['ID', 'Negara', 'Tahun_bulan', 'prod_result', 'Sales_result']);

// Ambil data dari database
$query = mysqli_query($conn, "SELECT * FROM penjualan_app");
while ($row = mysqli_fetch_assoc($query)) {
    fputcsv($output, $row);
}
fclose($output);
?>
