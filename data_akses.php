<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['username'];

// Ambil data pengguna dari database
$query = "SELECT nama_lengkap, kebutuhan_kulkas FROM users WHERE email = '$email' LIMIT 1";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Pengguna</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .container {
      max-width: 600px;
      margin: 60px auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
    }
    .info-label {
      font-weight: 500;
      color: #555;
    }
    .info-value {
      font-size: 1.2rem;
      font-weight: bold;
      color: #000;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="profile-card text-center">
     <div class="mb-3">
  <div class="info-label">👤 Username</div>
  <div class="info-value"><?= htmlspecialchars($_SESSION['username']); ?></div>
</div>

<div class="mb-3">
  <div class="info-label">🔐 Level Akses</div>
  <div class="info-value"><?= htmlspecialchars($_SESSION['level']); ?></div>
</div>

  <a href="profile.php" class="btn btn-secondary">Kembali ke Profil</a>
</div>

</body>
</html>
