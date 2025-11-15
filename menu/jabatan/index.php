<?php
require_once __DIR__ . '/../../models/Jabatan.php';

$jabatanModel = new Jabatan();

// 1) Hapus jika ada parameter 'hapus'
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $res = $jabatanModel->delete($id);
    echo "<script>
            alert('{$res['message']}');
            window.location.href='?page=jabatan';
          </script>";
    exit;
}

$jabatanList = $jabatanModel->getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Jabatan</title>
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
    <h2 class="text-start my-3 py-2 page-title">Daftar Jabatan :</h2>
    <div class="d-flex justify-content-start mb-3">
      <a href="?page=tambah_jabatan" class="btn btn-light">Tambah Jabatan</a>
    </div>

    <table class="table table-dark table-bordered align-middle">
      <thead>
        <tr>
          <th>Jabatan</th>
          <th>Gaji Pokok</th>
          <th>Tunjangan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($jabatanList as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row['jabatan']) ?></td>
            <td><?= number_format($row['gaji_pokok'], 0, ',', '.') ?></td>
            <td><?= number_format($row['tunjangan'], 0, ',', '.') ?></td>
            <td>
              <a href="?page=detail_jabatan&id=<?= $row['id_jabatan'] ?>" class="btn btn-light btn-sm">Detail</a>
              <a href="?page=edit_jabatan&id=<?= $row['id_jabatan'] ?>" class="btn btn-warning btn-sm">Edit</a>
              <a href="?page=jabatan&hapus=<?= $row['id_jabatan'] ?>" class="btn btn-danger btn-sm"
                 onclick="return confirm('Yakin ingin menghapus jabatan <?= addslashes($row['jabatan']) ?>?')">
                Hapus
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
