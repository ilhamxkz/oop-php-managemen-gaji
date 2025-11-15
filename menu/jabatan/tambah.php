<?php
require_once __DIR__ . '/../../models/Jabatan.php';

$jabatanModel = new Jabatan();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $data = [
    'jabatan'    => $_POST['jabatan'],
    'gaji_pokok' => $_POST['gaji_pokok'],
    'tunjangan'  => $_POST['tunjangan'],
  ];

  $res = $jabatanModel->insert($data);
  $message = $res['message'];

  if ($res['success']) {
    echo "<script>
                alert('{$message}');
                window.location.href = '?page=jabatan';
              </script>";
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Tambah Jabatan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <div class="container-fluid mt-4">
    <h5 class="mb-3 text-start">Silahkan Isi Terkait Jabatan Yang Akan Di Tambahkan :</h5>

    <?php if ($message && !$_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
      <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form action="" method="POST">
      <div class="row mb-3">
        <label for="jabatan" class="col-sm-2 col-form-label">Jabatan :</label>
        <div class="col-sm-9">
          <input type="text" id="jabatan" name="jabatan" class="form-control" required>
        </div>
      </div>
      <div class="row mb-3">
        <label for="gaji_pokok" class="col-sm-2 col-form-label">Gaji Pokok :</label>
        <div class="col-sm-9">
          <input type="number" id="gaji_pokok" name="gaji_pokok" class="form-control" required>
        </div>
      </div>
      <div class="row mb-3">
        <label for="tunjangan" class="col-sm-2 col-form-label">Tunjangan :</label>
        <div class="col-sm-9">
          <input type="number" id="tunjangan" name="tunjangan" class="form-control" required>
        </div>
      </div>
      <div class="row">
        <div class="offset-sm-2 col-sm-2">
          <button type="submit" class="btn btn-primary">Tambah Jabatan</button>
        </div>
      </div>
    </form>
  </div>
</body>

</html>