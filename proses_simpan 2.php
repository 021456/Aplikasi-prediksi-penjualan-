<?php
// ====== Koneksi ke Database ======
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_penjualan"; // ganti sesuai nama DB kamu

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// ====== Proses Tambah ======
if (isset($_POST['tambah'])) {
    $negara   = $_POST['negara'];
    $januari  = $_POST['januari'];
    $februari = $_POST['februari'];
    $maret    = $_POST['maret'];
    $april    = $_POST['april'];
    $mei      = $_POST['mei'];
    $juni     = $_POST['juni'];

    $stmt = $conn->prepare("INSERT INTO penjualan (negara, januari, februari, maret, april, mei, juni) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("siiiiii", $negara, $januari, $februari, $maret, $april, $mei, $juni);
    $stmt->execute();
    header("Location: admin.php");
    exit;
}

// ====== Proses Edit ======
if (isset($_POST['edit'])) {
    $id       = $_POST['id'];
    $negara   = $_POST['negara'];
    $januari  = $_POST['januari'];
    $februari = $_POST['februari'];
    $maret    = $_POST['maret'];
    $april    = $_POST['april'];
    $mei      = $_POST['mei'];
    $juni     = $_POST['juni'];

    $stmt = $conn->prepare("UPDATE penjualan SET negara=?, januari=?, februari=?, maret=?, april=?, mei=?, juni=? WHERE id=?");
    $stmt->bind_param("siiiiiii", $negara, $januari, $februari, $maret, $april, $mei, $juni, $id);
    $stmt->execute();
    header("Location: admin.php");
    exit;
}

// ====== Proses Hapus ======
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM penjualan WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin.php");
    exit;
}

// ====== Ambil Data ======
$data = $conn->query("SELECT * FROM penjualan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <h2 class="mb-4">📊 Data Penjualan</h2>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fas fa-plus-circle me-1"></i> Tambah Data
    </button>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Negara</th>
                <th>Jan</th>
                <th>Feb</th>
                <th>Mar</th>
                <th>Apr</th>
                <th>Mei</th>
                <th>Jun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $data->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['negara'] ?></td>
                <td><?= $row['januari'] ?></td>
                <td><?= $row['februari'] ?></td>
                <td><?= $row['maret'] ?></td>
                <td><?= $row['april'] ?></td>
                <td><?= $row['mei'] ?></td>
                <td><?= $row['juni'] ?></td>
                <td>
                    <button 
                        class="btn btn-warning btn-sm text-white btn-edit"
                        data-id="<?= $row['id'] ?>"
                        data-negara="<?= htmlspecialchars($row['negara']) ?>"
                        data-jan="<?= $row['januari'] ?>"
                        data-feb="<?= $row['februari'] ?>"
                        data-mar="<?= $row['maret'] ?>"
                        data-apr="<?= $row['april'] ?>"
                        data-mei="<?= $row['mei'] ?>"
                        data-jun="<?= $row['juni'] ?>"
                        data-bs-toggle="modal" 
                        data-bs-target="#modalEdit"
                    ><i class="fas fa-edit"></i></button>

                    <a href="admin.php?hapus=<?= $row['id'] ?>" 
                       class="btn btn-danger btn-sm" 
                       onclick="return confirm('Yakin mau hapus data ini?')">
                       <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalTambahLabel"><i class="fas fa-plus-circle me-2"></i>Tambah Data Penjualan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-bold">Negara</label>
            <input type="text" name="negara" class="form-control" required>
          </div>
          <div class="row g-3">
            <?php
            $bulan = ['januari'=>'Jan','februari'=>'Feb','maret'=>'Mar','april'=>'Apr','mei'=>'Mei','juni'=>'Jun'];
            foreach($bulan as $key=>$label): ?>
            <div class="col-md-2">
              <label class="form-label fw-bold"><?= $label ?></label>
              <input type="number" name="<?= $key ?>" class="form-control" value="0">
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="tambah" class="btn btn-success"><i class="fas fa-save me-1"></i> Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title" id="modalEditLabel"><i class="fas fa-edit me-2"></i>Edit Data Penjualan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST">
        <input type="hidden" name="id" id="edit_id">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-bold">Negara</label>
            <input type="text" name="negara" id="edit_negara" class="form-control" required>
          </div>
          <div class="row g-3">
            <?php foreach($bulan as $key=>$label): ?>
            <div class="col-md-2">
              <label class="form-label fw-bold"><?= $label ?></label>
              <input type="number" name="<?= $key ?>" id="edit_<?= $key ?>" class="form-control">
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="edit" class="btn btn-warning text-white"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function(){
    document.querySelectorAll(".btn-edit").forEach(function(button){
        button.addEventListener("click", function(){
            document.getElementById("edit_id").value       = this.dataset.id;
            document.getElementById("edit_negara").value   = this.dataset.negara;
            document.getElementById("edit_januari").value  = this.dataset.jan;
            document.getElementById("edit_februari").value = this.dataset.feb;
            document.getElementById("edit_maret").value    = this.dataset.mar;
            document.getElementById("edit_april").value    = this.dataset.apr;
            document.getElementById("edit_mei").value      = this.dataset.mei;
            document.getElementById("edit_juni").value     = this.dataset.jun;
        });
    });
});
</script>
</body>
</html>
