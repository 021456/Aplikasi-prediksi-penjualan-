<?php
require 'koneksi.php';
$id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM penjualan WHERE id=$id");
header("Location: admin.php");
exit;
?>
