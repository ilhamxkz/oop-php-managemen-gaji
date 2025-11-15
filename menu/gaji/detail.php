<?php
require_once __DIR__ . '/../../models/Gaji.php';
require_once __DIR__ . '/../../koneksi.php';

// koneksi database
$db = new Database();
$gajiModel = new Gaji($db);

if (isset($_GET['id'])) {
    $id_gaji = $_GET['id'];

    $gaji = $gajiModel->getDetailById($id_gaji);

    if (!$gaji) {
        echo "<script>
                alert('Data Gaji tidak ditemukan!');
                window.location.href = '?page=gaji';
              </script>";
        exit;
    }
} else {
    echo "<script>
            alert('ID Gaji tidak valid!');
            window.location.href = '?page=gaji';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Gaji Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5 ">
        <div class="card shadow-lg bg-black">
            <div class="card-header border border-bottom-0 text-white">
                <h3 class="mb-0">Detail Gaji Karyawan</h3>
            </div>
            <div class="card-body border border-top-0 text-white">
                <div class="row">
                    <div class="col-md-5 text-center ">
                        <?php
                        $foto_karyawan = !empty($gaji['foto']) ? "uploads/" . $gaji['foto'] : "LogoIS.png";
                        ?>
                        <img src="<?= $foto_karyawan ?>" alt="Foto Karyawan" class="rounded-circle img-fluid border" style="width: 350px; height: 300px;">
                        <h5 class="mt-3 fw-bold"><?= $gaji['nama'] ?></h5>
                        <span class="badge bg-success"><?= $gaji['status'] ?></span>
                    </div>
                    <div class="col-md-7 d-flex flex-column justify-content-center">
                        <div class="mb-2"><strong>ID Gaji:</strong> <?= $gaji['id_gaji'] ?></div>
                        <div class="mb-2"><strong>Nama:</strong> <?= $gaji['nama'] ?></div>
                        <div class="mb-2"><strong>Jabatan:</strong> <?= $gaji['jabatan'] ?></div>
                        <div class="mb-2"><strong>Rating:</strong> <?= $gaji['rating'] ?> (<?= $gaji['presentase_bonus'] ?>)</div>
                        <div class="mb-2"><strong>Gaji Pokok:</strong> Rp<?= number_format($gaji['gaji_pokok'], 0, ',', '.') ?></div>
                        <div class="mb-2"><strong>Tunjangan:</strong> Rp<?= number_format($gaji['tunjangan'], 0, ',', '.') ?></div>
                        <div class="mb-2"><strong>Tarif Lembur:</strong> Rp<?= number_format($gaji['tarif'], 0, ',', '.') ?></div>
                        <div class="mb-2"><strong>Lama Lembur:</strong> <?= $gaji['lama_lembur'] ?> jam</div>
                        <div class="mb-2"><strong>Total Lembur:</strong> Rp<?= number_format($gaji['total_lembur'], 0, ',', '.') ?></div>
                        <div class="mb-2"><strong>Total Bonus:</strong> Rp<?= number_format($gaji['total_bonus'], 0, ',', '.') ?></div>
                        <div class="mb-2"><strong>Total Tunjangan:</strong> Rp<?= number_format($gaji['total_tunjangan'], 0, ',', '.') ?></div>
                        <div class="mb-2"><strong>Total Pendapatan:</strong> Rp<?= number_format($gaji['total_pendapatan'], 0, ',', '.') ?></div>
                        <div class="mb-2"><strong>Periode:</strong> <?= $gaji['periode'] ?></div>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="?page=gaji" class="btn btn-primary">Kembali</a>
            </div>
        </div>
    </div>
</body>

</html>