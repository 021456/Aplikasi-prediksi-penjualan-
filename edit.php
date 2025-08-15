<?php

session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

include 'koneksi.php';

$id = intval($_GET['id']);
$query = "SELECT * FROM data_penjualan WHERE id = $id";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_POST['submit'])) {
    $negara = $_POST['negara'];
    $tahun_bulan = $_POST['tahun_bulan'];
    $prod_result = $_POST['prod_result'];
    $sales_result = $_POST['sales_result'];

    $update = "UPDATE data_penjualan SET 
                negara = '$negara',
                tahun_bulan = '$tahun_bulan',
                prod_result = '$prod_result',
                sales_result = '$sales_result'
              WHERE id = $id";

    if (mysqli_query($conn, $update)) {
        header("Location: index.php?status=updated");
    } else {
        echo "Gagal update data: - edit.php:36" . mysqli_error($conn);
    }
}
?>

<h2>Edit Data</h2>
    <form method="post">
        Negara: <input type="text" name="negara" value="<?= htmlspecialchars($data['negara']) ?>" required><br><br>
        Tahun-Bulan: <input type="month" name="tahun_bulan" value="<?= htmlspecialchars($data['tahun_bulan']) ?>" required><br><br>
        Hasil Produksi: <input type="number" name="prod_result" value="<?= htmlspecialchars($data['prod_result']) ?>" required><br><br>
        Hasil Penjualan: <input type="number" name="sales_result" value="<?= htmlspecialchars($data['sales_result']) ?>" required><br><br>
        <button type="submit" name="submit">Update</button>
    </form>
</body>
</html>
