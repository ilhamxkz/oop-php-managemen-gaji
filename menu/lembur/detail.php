<?php
require_once __DIR__ . '/../../models/Lembur.php';

$lemburModel = new Lembur();

// 1) Validasi ID lembur
if (!isset($_GET['id'])) {
    echo "<script>
            alert('ID lembur tidak valid.');
            window.location.href='?page=lembur';
          </script>";
    exit;
}
$id = (int) $_GET['id'];

// 2) Ambil data lembur
$lembur = $lemburModel->getById($id);
if (!$lembur) {
    echo "<script>
            alert('Data lembur tidak ditemukan.');
            window.location.href='?page=lembur';
          </script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Lembur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5 bg-black">
    <div class="card shadow-lg">
      <div class="card-header border border-bottom-0 text-white">
        <h3 class="mb-0">Detail Lembur</h3>
      </div>
      <div class="card-body border border-top-0 text-white">
        <div class="row justify-content-center">
          <div class="col-md-8 text-center">
            <p><strong>ID Lembur :</strong> <?= htmlspecialchars($lembur['id_lembur']) ?></p>
            <p><strong>Tarif :</strong> Rp<?= number_format($lembur['tarif'], 0, ',', '.') ?></p>
          </div>
        </div>
      </div>
      <div class="card-footer text-end">
        <a href="?page=lembur" class="btn btn-primary">Kembali</a>
      </div>
    </div>
  </div>
</body>
</html>
