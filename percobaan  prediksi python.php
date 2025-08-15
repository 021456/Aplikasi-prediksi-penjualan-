<?php
$tahun = 2024;
$bulan = 6;
$command = escapeshellcmd("python predict.py $tahun $bulan");
$output = shell_exec($command);
echo "Prediksi Penjualan:  Untitled1:6 - percobaan  prediksi python.php:6" . $output;
?>
