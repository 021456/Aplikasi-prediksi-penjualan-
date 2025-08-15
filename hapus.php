<?php
include 'koneksi.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tidak valid!");
}

$id = intval($_GET['id']);

// Query
$sql = "DELETE FROM data_penjualan WHERE id = ?";

// Debug kalau query gagal
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error . " | SQL: " . $sql);
}
$sql = "DELETE FROM penjualan WHERE id = ?";
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php?status=deleted");
    exit;
} else {
    echo "Gagal menghapus data: - hapus.php:25" . $conn->error;
}

$stmt->close();
$conn->close();
?>
