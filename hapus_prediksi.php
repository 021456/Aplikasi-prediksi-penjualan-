<?php
include 'koneksi.php';
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM prediksi WHERE id_prediksi='$id'");
header("Location: prediksi.php");
