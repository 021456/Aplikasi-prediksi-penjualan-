<?php
require 'koneksi.php';

$id = (int)$_GET['id'];

$query = "SELECT * FROM penjualan WHERE id=$id";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $negara = mysqli_real_escape_string($conn, $_POST['negara']);
    $penjualan = $_POST['penjualan_bulan'];
    $fields = ['jan','feb','mar','apr','mei','jun'];
    $set = [];
    foreach ($fields as $f) {
        $val = (int)$penjualan[$f];
        $set[] = "$f=$val";
    }
    $setStr = implode(",", $set);
    $update = "UPDATE penjualan SET negara='$negara', $setStr WHERE id=$id";
    if (mysqli_query($conn, $update)) {
        header("Location: admin.php");
        exit;
    } else {
        die("Error update: " . mysqli_error($conn));
    }
}
?>

<form method="post">
  <label>Negara:</label>
  <input type="text" name="negara" value="<?= htmlspecialchars($data['negara']); ?>" required>
  <br>
  <?php foreach (['jan','feb','mar','apr','mei','jun'] as $b): ?>
    <label><?= ucfirst($b); ?>:</label>
    <input type="number" name="penjualan_bulan[<?= $b; ?>]" value="<?= $data[$b]; ?>">
    <br>
  <?php endforeach; ?>
  <button type="submit">Simpan Perubahan</button>
</form>
