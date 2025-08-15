<?php
include 'koneksi.php';

if (($handle = fopen($_FILES['file']['tmp_name'], "r")) !== FALSE) {
    fgetcsv($handle); // lewati header
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        $nama = $data[0];
        $kebutuhan = $data[1];
        mysqli_query($conn, "INSERT INTO data_penjualan (nama_lengkap, kebutuhan_kulkas) VALUES ('$nama', '$kebutuhan')");
    }
    fclose($handle);
    echo "Import berhasil.  Untitled1:12 - import.php:12";
}
?>

<form method="POST" enctype="multipart/form-data" action="import_csv.php">
  <input type="file" name="file">
  <button type="submit">Upload CSV</button>
</form>
