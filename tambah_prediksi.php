<?php
// Koneksi ke database
require 'koneksi.php';

// Pesan notifikasi
$pesan = "";
$warnaPesan = "";

// Ambil daftar produk
$produkList = $conn->query("SELECT id_produk, nama_produk FROM produk ORDER BY nama_produk ASC");

// Proses form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_produk = intval($_POST['id_produk'] ?? 0);
    $periode = trim($_POST['periode'] ?? '');
    $nilai_prediksi = trim($_POST['nilai_prediksi'] ?? '');

    // Cek apakah produk ada
    $cekProduk = $conn->prepare("SELECT COUNT(*) FROM produk WHERE id_produk = ?");
    $cekProduk->bind_param("i", $id_produk);
    $cekProduk->execute();
    $cekProduk->bind_result($jumlahProduk);
    $cekProduk->fetch();
    $cekProduk->close();

    if ($jumlahProduk > 0 && !empty($periode) && is_numeric($nilai_prediksi)) {
        $stmt = $conn->prepare("INSERT INTO prediksi (id_produk, periode, nilai_prediksi) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("isi", $id_produk, $periode, $nilai_prediksi);
            if ($stmt->execute()) {
                $pesan = "✅ Data berhasil disimpan!";
                $warnaPesan = "success";
            } else {
                $pesan = "❌ Gagal menyimpan data: " . $stmt->error;
                $warnaPesan = "error";
            }
            $stmt->close();
        } else {
            $pesan = "❌ Gagal mempersiapkan query.";
            $warnaPesan = "error";
        }
    } else {
        $pesan = "⚠️ Data tidak lengkap atau produk tidak valid.";
        $warnaPesan = "warning";
    }
}

// Ambil semua data prediksi
$result = $conn->query("
    SELECT p.id, pr.nama_produk, p.periode, p.nilai_prediksi
    FROM prediksi p
    JOIN produk pr ON p.id_produk = pr.id_produk
    ORDER BY p.periode DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Prediksi</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f6f8;
            padding: 20px;
            color: #333;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 15px;
        }
        .container {
            max-width: 900px;
            margin: auto;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        label {
            font-weight: 600;
            margin-top: 10px;
            display: block;
        }
        select, input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.2s;
        }
        select:focus, input:focus {
            border-color: #27ae60;
            box-shadow: 0 0 5px rgba(39, 174, 96, 0.3);
            outline: none;
        }
        button {
            background-color: #27ae60;
            color: white;
            font-weight: bold;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            font-size: 15px;
            transition: 0.2s;
        }
        button:hover {
            background-color: #219150;
        }
        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .warning { background: #fff3cd; color: #856404; }
        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.08);
        }
        th, td {
            border-bottom: 1px solid #eee;
            padding: 12px;
            text-align: center;
            font-size: 14px;
        }
        th {
            background: #27ae60;
            color: white;
            font-size: 15px;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .back-btn {
            display: inline-block;
            padding: 8px 14px;
            background: #7f8c8d;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .back-btn:hover {
            background: #606d6e;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="prediksi.php" class="back-btn">⬅ Zurück</a>
    <h2>Tambah Prediksi Penjualan</h2>

    <?php if ($pesan): ?>
        <div class="alert <?= $warnaPesan; ?>"><?= $pesan; ?></div>
    <?php endif; ?>

    <div class="card">
        <form action="" method="POST">
            <label>Produk:</label>
            <select name="id_produk" required>
                <option value="">-- Pilih Produk --</option>
                <?php if ($produkList->num_rows > 0): ?>
                    <?php while ($p = $produkList->fetch_assoc()): ?>
                        <option value="<?= $p['id_produk']; ?>"><?= htmlspecialchars($p['nama_produk']); ?></option>
                    <?php endwhile; ?>
                <?php endif; ?>
            </select>

            <label>Periode:</label>
            <input type="date" name="periode" required>

            <label>Nilai Prediksi:</label>
            <input type="number" name="nilai_prediksi" placeholder="Masukkan nilai prediksi" required>

            <button type="submit">💾 Simpan Data</button>
        </form>
    </div>
</body>
</html>
