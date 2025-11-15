<?php
require_once __DIR__ . '/../../models/Lembur.php';

$lemburModel = new Lembur();
$message = '';

// Tangani form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'tarif' => $_POST['tarif']
    ];

    $res = $lemburModel->insert($data);
    $message = $res['message'];

    if ($res['success']) {
        echo "<script>
                alert('{$message}');
                window.location.href = '?page=lembur';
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
  <title>Tambah Lembur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container-fluid mt-4">
    <h5 class="mb-3 text-start">Silahkan Isi Terkait Lembur Yang Akan Ditambahkan :</h5>

    <?php if ($message && !$_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
      <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form action="" method="POST">
      <div class="row mb-3">
        <label for="tarif" class="col-sm-2 col-form-label">Tarif Lembur :</label>
        <div class="col-sm-9">
          <input
            type="number"
            step="0.01"
            id="tarif"
            name="tarif"
            class="form-control"
            required
            value="<?= isset($_POST['tarif']) ? htmlspecialchars($_POST['tarif']) : '' ?>"
          >
        </div>
      </div>

      <div class="row">
        <div class="offset-sm-2 col-sm-2">
          <button type="submit" class="btn btn-primary">Tambah Lembur</button>
        </div>
      </div>
    </form>
  </div>
</body>
</html>
