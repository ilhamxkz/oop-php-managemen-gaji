<?php
require_once __DIR__ . '/../../models/Jabatan.php';

$jabatanModel = new Jabatan();

// 1) Pastikan ada ID di URL
if (!isset($_GET['id'])) {
  echo "<script>alert('ID jabatan tidak valid.'); window.location.href='?page=jabatan';</script>";
  exit;
}
$id = (int) $_GET['id'];

// 2) Ambil data jabatan yang akan di-edit
$jabatan = $jabatanModel->getById($id);
if (!$jabatan) {
  echo "<script>alert('Data jabatan tidak ditemukan.'); window.location.href='?page=jabatan';</script>";
  exit;
}

// 3) Tangani form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $data = [
    'jabatan'    => $_POST['jabatan'],
    'gaji_pokok' => $_POST['gaji_pokok'],
    'tunjangan'  => $_POST['tunjangan'],
  ];

  $res = $jabatanModel->update($id, $data);

  if ($res['success']) {
    echo "<script>alert('{$res['message']}'); window.location.href='?page=jabatan';</script>";
    exit;
  } else {
    $error = $res['message'];
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Edit Jabatan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <div class="container-fluid mt-4">
    <h5 class="mb-3">Silahkan Update Jabatan :</h5>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= ($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="row mb-3">
        <label for="jabatan" class="col-sm-2 col-form-label">Jabatan :</label>
        <div class="col-sm-9">
          <input
            type="text"
            id="jabatan"
            name="jabatan"
            class="form-control"
            required
            value="<?= htmlspecialchars($jabatan['jabatan']) ?>">
        </div>
      </div>

      <div class="row mb-3">
        <label for="gaji_pokok" class="col-sm-2 col-form-label">Gaji Pokok :</label>
        <div class="col-sm-9">
          <input
            type="number"
            id="gaji_pokok"
            name="gaji_pokok"
            class="form-control"
            required
            value="<?= ($jabatan['gaji_pokok']) ?>">
        </div>
      </div>

      <div class="row mb-3">
        <label for="tunjangan" class="col-sm-2 col-form-label">Tunjangan :</label>
        <div class="col-sm-9">
          <input
            type="number"
            id="tunjangan"
            name="tunjangan"
            class="form-control"
            required
            value="<?= ($jabatan['tunjangan']) ?>">
        </div>
      </div>

      <div class="row">
        <div class="offset-sm-2 col-sm-2">
          <button type="submit" class="btn btn-primary">Simpan Jabatan</button>
        </div>
      </div>
    </form>
  </div>
</body>

</html>