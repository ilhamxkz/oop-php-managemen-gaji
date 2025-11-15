<?php
require_once __DIR__ . '/../../models/karyawan.php';

$karyawan = new Karyawan();
$result = $karyawan->getAll(); // Memastikan variabel $result terisi dengan data karyawan

// Menambahkan logika untuk menghapus data jika ada parameter 'hapus'
if (isset($_GET['hapus'])) {
    $id_karyawan = $_GET['hapus'];
    $karyawan = new Karyawan();
    $deleteResult = $karyawan->delete($id_karyawan);

    // Menangani hasil penghapusan
    if ($deleteResult) {
        echo "<script>alert('Karyawan berhasil dihapus');</script>";
        echo "<script>window.location.href = '?page=karyawan';</script>"; // Redirect setelah menghapus
    } else {
        echo "<script>alert('Terjadi kesalahan saat menghapus karyawan');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Bootstrap (jika sudah terload di layout utama, boleh dihapus) -->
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
    <h2 class="text-start my-3 py-2 page-title">Daftar Karyawan :</h2>
    <div class="d-flex justify-content-start mb-3">
        <a href="?page=tambah_karyawan" class="btn btn-light">Tambah Karyawan</a>
    </div>

    <div >
      <table class="table table-dark table-bordered align-middle">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Divisi</th>
            <th>Jabatan</th>
            <th>Alamat</th>
            <th>Jenis Kelamin</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['nama']) ?></td>
              <td><?= htmlspecialchars($row['divisi']) ?></td>
              <td><?= htmlspecialchars($row['jabatan']) ?></td>
              <td><?= htmlspecialchars($row['alamat']) ?></td>
              <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
              <td><?= htmlspecialchars($row['status']) ?></td>
              <td>
                <a href="?page=detail_karyawan&id=<?= $row['id_karyawan'] ?>" class="btn btn-light btn-sm">Detail</a>
                <a href="?page=edit_karyawan&id=<?= $row['id_karyawan'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="index.php?page=karyawan&hapus=<?= $row['id_karyawan'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
</div>
</body>
</html>
