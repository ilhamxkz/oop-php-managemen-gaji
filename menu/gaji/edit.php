<?php
require_once __DIR__ . '/../../models/Gaji.php';
require_once __DIR__ . '/../../models/Karyawan.php';
require_once __DIR__ . '/../../models/Lembur.php';

$gajiModel     = new Gaji(new Database());
$karyawanModel = new Karyawan(new Database());
$lemburModel   = new Lembur(new Database());

if (!isset($_GET['id'])) {
    echo "<script>alert('ID gaji tidak ditemukan.'); window.location.href='?page=gaji';</script>";
    exit;
}

$id = (int) $_GET['id'];
$gaji = $gajiModel->getById($id);

if (!$gaji) {
    echo "<script>alert('Data gaji tidak ditemukan.'); window.location.href='?page=gaji';</script>";
    exit;
}

$error = "";

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_karyawan = $_POST['id_karyawan'];
    $id_lembur   = $_POST['id_lembur'];
    $lama_lembur = $_POST['lama_lembur'];
    $periode     = $_POST['periode'];

    if ($gajiModel->updateGaji($id, $id_karyawan, $id_lembur, $lama_lembur, $periode)) {
        echo "<script>alert('Gaji berhasil diperbarui.'); window.location.href='?page=gaji';</script>";
        exit;
    } else {
        $error = "Gagal memperbarui data gaji.";
    }
}



// Ambil list untuk form
$karyawanList = $karyawanModel->getAll();
$lemburList   = $lemburModel->getAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Gaji</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container-fluid mt-4">
        <h5 class="mb-3">Edit Gaji Karyawan</h5>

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
                            <option value="<?= $row['id_karyawan'] ?>" <?= ($gaji['id_karyawan'] == $row['id_karyawan']) ? 'selected' : '' ?>>
                                <?= $row['nama'] ?>
                            </option>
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
                            <option value="<?= $row['id_lembur'] ?>" <?= ($gaji['id_lembur'] == $row['id_lembur']) ? 'selected' : '' ?>>
                                <?= $row['tarif'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Lama Lembur :</label>
                <div class="col-sm-9">
                    <input type="number" name="lama_lembur" class="form-control" required value="<?= $gaji['lama_lembur'] ?>">
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Periode :</label>
                <div class="col-sm-9">
                    <input type="date" name="periode" class="form-control" required value="<?= $gaji['periode'] ?>">
                </div>
            </div>

            <div class="row">
                <div class="offset-sm-2 col-sm-2">
                    <button type="submit" class="btn btn-primary">Simpan Gaji</button>
                </div>
            </div>
        </form>
    </div>
</body>

</html>