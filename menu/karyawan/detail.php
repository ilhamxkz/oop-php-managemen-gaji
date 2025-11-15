<?php
require_once __DIR__ . '/../../models/karyawan.php';

$karyawanModel = new Karyawan();

if (isset($_GET['id'])) {
    $karyawan = $karyawanModel->getById($_GET['id']);
    if (!$karyawan) {
        echo "<script>alert('Data tidak ditemukan'); window.location.href='?page=karyawan';</script>";
        exit;
    }
} else {
    echo "<script>alert('ID tidak ditemukan'); window.location.href='?page=karyawan';</script>";
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-lg bg-black">
            <div class="card-header border border-bottom-0 text-white">
                <h3 class="mb-0">Detail Karyawan</h3>
            </div>
            <div class="card-body border border-top-0 text-white">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <?php
                        $foto_karyawan = !empty($karyawan['foto']) ? "uploads/" . $karyawan['foto'] : "LogoIS.png";
                        ?>
                        <img src="<?= $foto_karyawan ?>" alt="Foto Karyawan" class="rounded-circle img-fluid border" style="width: 350px; height: 300px;">
                        <h5 class="mt-3 fw-bold"><?= $karyawan['nama'] ?></h5>
                        <span class="badge bg-success"><?= $karyawan['status'] ?></span>
                    </div>
                    <div class="col-md-8 d-flex flex-column justify-content-center">
                        <div class="mb-2"><strong>ID Karyawan:</strong> <?= $karyawan['id_karyawan'] ?></div>
                        <div class="mb-2"><strong>Nama:</strong> <?= $karyawan['nama'] ?></div>
                        <div class="mb-2"><strong>Divisi:</strong> <?= $karyawan['divisi'] ?></div>
                        <div class="mb-2"><strong>Jabatan:</strong> <?= $karyawan['jabatan'] ?></div>
                        <div class="mb-2"><strong>Rating:</strong> <?= $karyawan['rating'] ?></div>
                        <div class="mb-2"><strong>Alamat:</strong> <?= $karyawan['alamat'] ?></div>
                        <div class="mb-2"><strong>Umur:</strong> <?= $karyawan['umur'] ?> Tahun</div>
                        <div class="mb-2"><strong>Jenis Kelamin:</strong> <?= $karyawan['jenis_kelamin'] ?></div>
                        <div class="mb-2"><strong>Tanggal Bergabung:</strong> <?= date('d M Y', strtotime($karyawan['created_at'])) ?></div>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="?page=karyawan" class="btn btn-primary">Kembali</a>
            </div>
        </div>
    </div>
</body>
</html>
