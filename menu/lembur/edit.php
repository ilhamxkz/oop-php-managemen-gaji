<?php
require_once __DIR__ . '/../../models/Lembur.php';

$lemburModel = new Lembur();

// 1) Validasi ID lembur
if (!isset($_GET['id'])) {
    echo "<script>
            alert('ID lembur tidak valid.');
            window.location.href='?page=lembur';
          </script>";
    exit;
}
$id = (int) $_GET['id'];

// 2) Ambil data lembur
$lembur = $lemburModel->getById($id);
if (!$lembur) {
    echo "<script>
            alert('Data lembur tidak ditemukan.');
            window.location.href='?page=lembur';
          </script>";
    exit;
}

$error = '';
// 3) Tangani POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['tarif' => $_POST['tarif']];
    $res  = $lemburModel->update($id, $data);

    if ($res['success']) {
        echo "<script>
                alert('{$res['message']}');
                window.location.href='?page=lembur';
              </script>";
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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Lembur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container-fluid mt-4">
    <h5 class="mb-3 text-start">Silahkan Update Lembur :</h5>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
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
            value="<?= htmlspecialchars($lembur['tarif']) ?>"
          >
        </div>
      </div>

      <div class="row">
        <div class="offset-sm-2 col-sm-2">
          <button type="submit" class="btn btn-primary">Simpan Lembur</button>
        </div>
      </div>
    </form>
  </div>
</body>
</html>
