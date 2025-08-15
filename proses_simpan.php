<?php
// Wajib: Mulai sesi di awal file
session_start();

// Cek apakah pengguna sudah login sebelum memproses data
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Panggil file koneksi
require 'koneksi.php';

// Pastikan request method adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil dan bersihkan data dari form
    $negara = htmlspecialchars($_POST['negara']);
    $penjualan_bulan = $_POST['penjualan_bulan'] ?? [];

    // Buat array untuk kolom dan placeholder
    $kolom = ['negara'];
    $placeholder = ['?'];
    $data_param = ['s', $negara];

    $bulan_list = ['jan','feb','mar','apr','mei','jun'];

    // Menyiapkan kolom dan placeholder untuk bulan
    foreach ($bulan_list as $b) {
        $kolom[] = $b;
        $placeholder[] = '?';
        // Ambil nilai dari form, pastikan berupa integer
        $value = (int)($penjualan_bulan[$b] ?? 0);
        $data_param[0] .= 'i'; // Tambah tipe data integer
        $data_param[] = $value;
    }

    // Gabungkan kolom dan placeholder menjadi string
    $kolom_string = implode(', ', $kolom);
    $placeholder_string = implode(', ', $placeholder);

    // Buat query INSERT menggunakan prepared statement
    $query = "INSERT INTO penjualan ($kolom_string) VALUES ($placeholder_string)";
    $stmt = $conn->prepare($query);

    // Periksa apakah prepared statement berhasil
    if ($stmt) {
        // Bind parameter secara dinamis
        call_user_func_array([$stmt, 'bind_param'], refValues($data_param));
        
        // Jalankan statement
        if ($stmt->execute()) {
            // Jika berhasil, redirect kembali ke admin.php
            header("Location: admin.php");
            exit;
        } else {
            // Jika gagal, tampilkan pesan error
            echo "Error: - proses_simpan.php:57" . $stmt->error;
        }
    } else {
        echo "Error preparing statement: - proses_simpan.php:60" . $conn->error;
    }
    
    // Tutup statement
    $stmt->close();
}

// Fungsi helper untuk bind_param
function refValues($arr){
    if (strnatcmp(phpversion(),'5.3') >= 0) // PHP 5.3+
    {
        $refs = array();
        foreach($arr as $key => $value)
            $refs[$key] = &$arr[$key];
        return $refs;
    }
    return $arr;
}
?>
