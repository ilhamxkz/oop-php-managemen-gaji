<?php
require_once __DIR__ . '/../../models/Jabatan.php';

$jabatanModel = new Jabatan();

// Validasi ID
if (!isset($_GET['id'])) {
  echo "<script>
            alert('ID jabatan tidak ditemukan.');
            window.location.href='?page=jabatan';
          </script>";
  exit;
}

$id = (int) $_GET['id'];
$jabatan = $jabatanModel->getById($id);

// Jika data tidak ada
if (!$jabatan) {
  echo "<script>
            alert('Data jabatan tidak ditemukan.');
            window.location.href='?page=jabatan';
          </script>";
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Detail Jabatan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <div class="container mt-5">
    <div class="card shadow-lg bg-black">
      <div class="card-header border border-bottom-0 text-white">
        <h3 class="mb-0">Detail Jabatan</h3>
      </div>
      <div class="card-body border border-bottom-0 text-white">
        <div class="row justify-content-center">
          <div class="col-md-8 text-center">
            <p><strong>ID Jabatan :</strong> <?= htmlspecialchars($jabatan['id_jabatan']) ?></p>
            <p><strong>Jabatan :</strong> <?= htmlspecialchars($jabatan['jabatan']) ?></p>
            <p><strong>Gaji Pokok :</strong> Rp<?= number_format($jabatan['gaji_pokok'], 0, ',', '.') ?></p>
            <p><strong>Tunjangan :</strong> Rp<?= number_format($jabatan['tunjangan'], 0, ',', '.') ?></p>
            <p><strong>Dibuat Pada :</strong> <?= date('d M Y, H:i', strtotime($jabatan['created_at'])) ?></p>
          </div>
        </div>
      </div>
      <div class="card-footer text-end">
        <a href="?page=jabatan" class="btn btn-primary">Kembali</a>
      </div>
    </div>
  </div>
</body>

</html>