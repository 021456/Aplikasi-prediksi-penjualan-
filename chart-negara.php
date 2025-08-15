<?php
header('Content-Type: application/json');
$data = [
    "negara" => ["Indonesia", "Malaysia", "Vietnam"],
    "penjualan" => [100, 80, 60]
];
echo json_encode($data);
?>
