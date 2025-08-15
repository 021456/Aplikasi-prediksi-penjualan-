<?php
$bulan = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun"];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Penjualan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-green-50 to-green-100 min-h-screen flex items-center justify-center p-6">

    <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-4xl">
        <!-- Judul -->
        <div class="flex items-center mb-6 border-b pb-4">
            <div class="bg-green-500 text-white p-3 rounded-lg">
                <i class="fas fa-plus text-lg"></i>
            </div>
            <h1 class="ml-4 text-2xl font-bold text-gray-800">Tambah Data Penjualan</h1>
        </div>

        <!-- Form -->
        <form action="proses_simpan.php" method="POST" class="space-y-6">
            <!-- Input Negara -->
            <div>
                <label for="negara" class="block text-sm font-semibold text-gray-700 mb-2">Nama Negara</label>
                <input type="text" name="negara" id="negara" placeholder="Contoh: Indonesia"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none" required>
            </div>

            <!-- Input Penjualan Bulanan -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">Penjualan per Bulan</label>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    <?php foreach ($bulan as $b): $field = strtolower($b); ?>
                        <div class="bg-gray-50 p-3 rounded-lg border">
                            <label class="block text-xs font-medium text-gray-500 mb-1"><?= $b; ?></label>
                            <input type="number" name="penjualan_bulan[<?= $field; ?>]" placeholder="0"
                                   class="w-full border border-gray-300 rounded-md px-2 py-1 focus:ring-2 focus:ring-green-400 focus:outline-none" min="0">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-end gap-4 pt-4 border-t">
                <a href="admin.php" 
