<?php
// Koneksi ke database
include 'koneksi.php';

if (isset($_POST['id'])) {
    $id       = $_POST['id'];
    $negara   = $_POST['negara'];
    $januari  = $_POST['januari'];
    $februari = $_POST['februari'];
    $maret    = $_POST['maret'];
    $april    = $_POST['april'];
    $mei      = $_POST['mei'];
    $juni     = $_POST['juni'];

    $sql = "UPDATE penjualan 
            SET negara=?, januari=?, februari=?, maret=?, april=?, mei=?, juni=? 
            WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siiiiiii", $negara, $januari, $februari, $maret, $april, $mei, $juni, $id);

    if ($stmt->execute()) {
        header("Location: admin.php?status=edit_success");
    } else {
        header("Location: admin.php?status=edit_failed");
    }
}
?>
