<?php

session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

// Koneksi ke database
include 'koneksi.php';

// Ambil parameter pencarian dan filter bulan/tahun
$cari  = isset($_GET['cari']) ? $_GET['cari'] : '';
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';

// Siapkan query dasar
$query = "SELECT * FROM penjualan_app_data_penjualan WHERE 1=1";

// Tambahkan filter pencarian (negara)
if (!empty($cari)) {
    $cari = mysqli_real_escape_string($conn, $cari);
    $query .= " AND negara LIKE '%$cari%'";
}

// Tambahkan filter bulan
if (!empty($bulan)) {
    $query .= " AND MONTH(tahun_bulan) = '$bulan'";
}

// Tambahkan filter tahun
if (!empty($tahun)) {
    $query .= " AND YEAR(tahun_bulan) = '$tahun'";
}

// Jalankan query
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query error: " . mysqli_error($conn) . "<br>Query: " . $query);
}

// Set header untuk export ke Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_penjualan.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>

<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Negara</th>
            <th>Tanggal</th>
            <th>Produksi</th>
            <th>Penjualan</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr> - export_excel.php:63";
            echo "<td>{$no}</td> - export_excel.php:64";
            echo "<td>{$row['negara']}</td> - export_excel.php:65";
            echo "<td>{$row['tahun_bulan']}</td> - export_excel.php:66";
            echo "<td>{$row['prod_result']}</td> - export_excel.php:67";
            echo "<td>{$row['sales_result']}</td> - export_excel.php:68";
            echo "</tr> - export_excel.php:69";
            $no++;
        }
        ?>
    </tbody>
</table>
