<?php
require_once __DIR__ . '/../../models/Lembur.php';

$lemburModel = new Lembur();

// 1) Hapus jika diminta
if (isset($_GET['hapus'])) {
  $res = $lemburModel->delete((int)$_GET['hapus']);
  echo "<script>
            alert('{$res['message']}');
            window.location.href='?page=lembur';
          </script>";
  exit;
}

$lemburs = $lemburModel->getAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Lembur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* ===== Override: hitam pekat + border putih ===== */
    .table.table-dark {
      background-color: #000 !important;    /* hitam pekat */
      color: #fff !important;               /* teks putih */
      border: 1px solid #fff !important;    /* border luar putih */
    }

    /* Header tetap hitam pekat + border putih antar sel */
    .table.table-dark thead,
    .table.table-dark thead th {
      background-color: #000 !important;
      color: #fff !important;
      border-color: #fff !important;
    }

    /* Sel dan th semua menggunakan border putih */
    .table.table-dark th,
    .table.table-dark td {
      border: 1px solid #fff !important;
      vertical-align: middle;
    }

    /* Baris hover sedikit berbeda supaya tetap terlihat di hitam */
    .table.table-dark tbody tr:hover {
      background-color: #111 !important;
    }

    /* Tombol outline agar border & teks putih */
    .btn-outline-light {
      border-color: #fff !important;
      color: #fff !important;
    }

    /* Opsional: agar container judul terlihat di background gelap */
    .page-title {
      color: #fff;
    }

    /* Pastikan body background tidak bikin tabel 'hilang' jika di halaman gelap */
    body {
      background-color: #050505;
    }
  </style>
</head>

<body>
  <div class="container-fluid py-4">
    <h2 class="text-start my-3 py-2 page-title">Daftar Lembur :</h2>
    <div class="d-flex justify-content-start mb-3">
      <a href="?page=tambah_lembur" class="btn btn-light">Tambah Lembur</a>
    </div>
    <div>
      <table class="table table-dark table-bordered align-middle">
        <thead>
          <tr>
            <th>Tarif</th>
            <th>Aksi</th>
          </tr>
        </thead>
      <tbody>
        <?php foreach ($lemburs as $row): ?>
          <tr>
            <td>Rp<?= number_format($row['tarif'], 0, ',', '.') ?></td>
            <td>
              <a href="?page=detail_lembur&id=<?= $row['id_lembur'] ?>" class="btn btn-light btn-sm">Detail</a>
              <a href="?page=edit_lembur&id=<?= $row['id_lembur'] ?>" class="btn btn-warning btn-sm">Edit</a>
              <a href="?page=lembur&hapus=<?= $row['id_lembur'] ?>"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin ingin menghapus tarif lembur Rp<?= number_format($row['tarif'], 0, ',', '.') ?>?')">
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