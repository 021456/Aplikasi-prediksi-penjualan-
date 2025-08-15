<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM penjualan WHERE id_penjualan='$id'"));

if (isset($_POST['update'])) {
    $produk = $_POST['produk'];
    $bulan = $_POST['priode'];
    $jumlah = $_POST['nilai_prediksi'];

    mysqli_query($conn, "UPDATE penjualan SET id_produk='$produk', priode='$priode', nilai_prediksi='$nilai_prediksi' WHERE id_penjualan='$id'");
    header("Location: index.php");
}
?>

<form method="POST">
    Produk: <input type="text" name="id_produk" value="<?= $data['id_produk'] ?>"><br>
    priode: <input type="text" name="priode" value="<?= $data['priode'] ?>"><br>
    nilai_prediksi: <input type="date" name="nilai_prediksi" value="<?= $data['nilai_prediksi'] ?>"><br>
    <button type="submit" name="update">Update</button>
</form>
