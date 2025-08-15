<?php
include 'koneksi.php';

// Ambil data dari database
$sql = "SELECT tahun_bulan, hasil_produksi, hasil_penjualan FROM data_penjualan ORDER BY tahun_bulan ASC";
$result = mysqli_query($conn, $sql);

$tanggal = [];
$produksi = [];
$penjualan = [];

while ($row = mysqli_fetch_assoc($result)) {
    $tanggal[] = $row['tahun_bulan'];
    $produksi[] = $row['hasil_produksi'];
    $penjualan[] = $row['hasil_penjualan'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Grafik Produksi dan Penjualan</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h2>Grafik Hasil Produksi dan Penjualan</h2>
    <canvas id="grafik" width="600" height="400"></canvas>

    <script>
        const ctx = document.getElementById('grafik').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($tanggal); ?>,
                datasets: [{
                    label: 'Hasil Produksi',
                    data: <?php echo json_encode($produksi); ?>,
                    borderColor: 'blue',
                    fill: false
                },
                {
                    label: 'Hasil Penjualan',
                    data: <?php echo json_encode($penjualan); ?>,
                    borderColor: 'green',
                    fill: false
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
