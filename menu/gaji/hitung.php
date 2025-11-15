<?php
require_once __DIR__ . '/../../models/Gaji.php';
require_once __DIR__ . '/../../models/Karyawan.php';
require_once __DIR__ . '/../../models/Lembur.php';

$gajiModel     = new Gaji(new Database());
$karyawanModel = new Karyawan(new Database());
$lemburModel   = new Lembur(new Database());

$error = "";

// Proses simpan gaji baru
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'id_karyawan' => $_POST['id_karyawan'],
        'id_lembur'   => $_POST['id_lembur'],
        'lama_lembur' => $_POST['lama_lembur'],
        'periode'     => $_POST['periode']
    ];

    $insert = $gajiModel->hitungGaji($data);

    if ($insert) {
        echo "<script>alert('Gaji berhasil dihitung.'); window.location.href='?page=gaji';</script>";
        exit;
    } else {
        $error = "Gagal menghitung gaji. Pastikan data karyawan, jabatan, rating, dan lembur sudah tersedia.";
    }
}

$karyawanList = $karyawanModel->getAll();
$lemburList   = $lemburModel->getAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hitung Gaji Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container-fluid mt-4">
        <h5 class="mb-3">Hitung Gaji Karyawan Baru</h5>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Karyawan :</label>
                <div class="col-sm-9">
                    <select name="id_karyawan" class="form-select" required>
                        <option value="">-- Pilih Karyawan --</option>
                        <?php foreach ($karyawanList as $row): ?>
                            <option value="<?= $row['id_karyawan'] ?>"><?= $row['nama'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Tarif Lembur :</label>
                <div class="col-sm-9">
                    <select name="id_lembur" class="form-select" required>
                        <option value="">-- Pilih Tarif --</option>
                        <?php foreach ($lemburList as $row): ?>
                            <option value="<?= $row['id_lembur'] ?>"><?= $row['tarif'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Lama Lembur (jam):</label>
                <div class="col-sm-9">
                    <input type="number" name="lama_lembur" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Periode :</label>
                <div class="col-sm-9">
                    <input type="date" name="periode" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="offset-sm-2 col-sm-2">
                    <button type="submit" class="btn btn-primary">Hitung & Simpan</button>
                </div>
            </div>
        </form>
    </div>
</body>

</html>