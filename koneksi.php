<?php
$conn = mysqli_connect("localhost", "root", "", "app_penjualan");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
