<?php
require_once __DIR__ . '/../../models/Gaji.php';

$gajiModel = new Gaji(new Database());

// Hapus data jika ada parameter 'hapus'
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  $res = $gajiModel->delete($id);
  echo "<script>
            alert('{$res['message']}');
            window.location.href='?page=gaji';
          </script>";
  exit;
}

// Ambil semua data gaji
$gajiList = $gajiModel->getAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Gaji</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .table.table-dark { background-color: #000 !important; color: #fff !important; border: 1px solid #fff !important; }
    .table.table-dark thead, .table.table-dark thead th { background-color: #000 !important; color: #fff !important; border-color: #fff !important; }
    .table.table-dark th, .table.table-dark td { border: 1px solid #fff !important; vertical-align: middle; }
    .table.table-dark tbody tr:hover { background-color: #111 !important; }
    .btn-outline-light { border-color: #fff !important; color: #fff !important; }
    .page-title { color: #fff; }
    body { background-color: #050505; }
  </style>
</head>

<body>
  <div class="container-fluid py-4">
    <h2 class="text-start my-3 py-2 page-title">Daftar Gaji :</h2>
    <div class="d-flex justify-content-start mb-3">
      <a href="?page=hitung_gaji" class="btn btn-light">Hitung Gaji</a>
    </div>

    <table class="table table-dark table-bordered align-middle">
      <thead>
        <tr>
          <th>Nama Karyawan</th>
          <th>Lama Lembur</th>
          <th>Total Lembur</th>
          <th>Total Bonus</th>
          <th>Total Tunjangan</th>
          <th>Total Pendapatan</th>
          <th>Periode</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($gajiList) > 0): ?>
          <?php foreach ($gajiList as $row) : ?>
            <tr>
              <td><?= htmlspecialchars($row['nama'] ?? 'Nama tidak ditemukan') ?></td>
              <td><?= htmlspecialchars($row['lama_lembur']) ?> jam</td>
              <td><?= number_format($row['total_lembur'], 0, ',', '.') ?></td>
              <td><?= number_format($row['total_bonus'], 0, ',', '.') ?></td>
              <td><?= number_format($row['total_tunjangan'], 0, ',', '.') ?></td>
              <td><?= number_format($row['total_pendapatan'], 0, ',', '.') ?></td>
              <td><?= htmlspecialchars($row['periode']) ?></td>
              <td>
                <a href="?page=detail_gaji&id=<?= $row['id_gaji'] ?>" class="btn btn-light btn-sm">Detail</a>
                <a href="?page=edit_gaji&id=<?= $row['id_gaji'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="?page=gaji&hapus=<?= $row['id_gaji'] ?>" class="btn btn-danger btn-sm"
                  onclick="return confirm('Yakin ingin menghapus gaji ID <?= $row['id_gaji'] ?>?')">
                  Hapus
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="9" class="text-center">Tidak ada data gaji.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>

</html>