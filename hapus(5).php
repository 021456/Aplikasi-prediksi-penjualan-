<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $query = "DELETE FROM data_penjualan WHERE id = '$id'";

  if ($conn->query($query)) {
    header("Location: index.php?pesan=sukses_hapus - index.php:40");
  } else {
    header("Location: index.php?pesan=gagal_hapus - index.php:43");
  }
} else {
  header("Location: index.php?pesan=gagal_hapus - index.php:43");
}
?>
