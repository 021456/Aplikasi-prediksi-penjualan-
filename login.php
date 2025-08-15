<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Einloggen | Verkaufssystem</title>
  <link rel="icon" href="assets/img/logo.png" type="image/png">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #6f86d6, #48c6ef);
      font-family: 'Segoe UI', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .login-box {
      background: #fff;
      padding: 40px 35px;
      border-radius: 15px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 420px;
      animation: fadeIn 0.6s ease-in-out;
    }

    .login-box h3 {
      font-weight: 700;
      color: #4e54c8;
    }

    .btn-primary {
      background: #4e54c8;
      border: none;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background: #3b41b4;
    }

    .form-control:focus {
      border-color: #4e54c8;
      box-shadow: 0 0 0 0.2rem rgba(78, 84, 200, 0.25);
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .text-muted small {
      font-size: 0.85rem;
    }
  </style>
</head>
<body>

  <div class="login-box">
    <h3 class="text-center mb-4"><i class="fas fa-lock"></i> Anmeldung am System</h3>
  <div class="d-flex justify-content-between align-items-center mb-4" style="width: 100%; max-width: 420px;">
    <img src="assets/img/logo-lg.png" alt="PT.LGEIN" style="height: 50px;">
    <img src="assets/img/logo-unpam.png" alt="UNPAM" style="height: 50px;">
</div>

    <!-- Pesan Error jika login gagal -->
    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger text-center">
        <i class="fas fa-exclamation-circle me-1"></i> Username atau Password salah!
      </div>
    <?php endif; ?>

    <form action="proses_login.php" method="POST">
      <div class="mb-3">
        <label for="username" class="form-label">Benutzername</label>
        <input type="text" name="username" id="username" class="form-control" required autofocus>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">passwort</label>
        <input type="password" name="password" id="password" class="form-control" required>
      </div>
      <div class="d-grid mb-2">
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-sign-in-alt me-1"></i> Einloggen
        </button>
      </div>
    </form>

    <p class="text-center text-muted mt-3">
      <small>&copy; <?= date('Y'); ?> Verkaufssystem PT. LGEIN </small>
    </p>
  </div>

</body>
</html>
