<?php
require_once __DIR__ . '/../../models/Rating.php';

$ratingModel = new Rating();

// Proses hapus jika ada parameter
if (isset($_GET['hapus'])) {
    $hapus = $ratingModel->delete($_GET['hapus']);
    echo "<script>
            alert('{$hapus['message']}');
            window.location.href = '?page=rating';
          </script>";
    exit;
}

// Ambil semua data rating
$ratings = $ratingModel->getAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Rating</title>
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
        <h2 class="text-start my-3 py-2 page-title">Daftar Rating :</h2>
        <div class="d-flex justify-content-start mb-3">
            <a href="?page=tambah_rating" class="btn btn-light">Tambah Rating</a>
        </div>

        <div>
          <table class="table table-dark table-bordered align-middle">
              <thead>
                  <tr>
                      <th>Rating</th>
                      <th>Presentase Bonus</th>
                      <th>Aksi</th>
                  </tr>
              </thead>
            <tbody>
                <?php if (!empty($ratings)): ?>
                    <?php foreach ($ratings as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['rating']) ?></td>
                            <td><?= htmlspecialchars($row['presentase_bonus']) ?></td>
                            <td>
                                <a href="?page=detail_rating&id=<?= $row['id_rating'] ?>" class="btn btn-light btn-sm">Detail</a>
                                <a href="?page=edit_rating&id=<?= $row['id_rating'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="?page=rating&hapus=<?= $row['id_rating'] ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center">Belum ada data rating</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>

</html>