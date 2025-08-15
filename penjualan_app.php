<?php
$conn = new mysqli("localhost", "root", "", "penjualan_app");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
session_start();
?>
