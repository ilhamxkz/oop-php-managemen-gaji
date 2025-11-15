<?php
require_once __DIR__ . '/../../models/Rating.php';

$ratingModel = new Rating();
$ratings = $ratingModel->getAll();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $data = [
    'rating'           => $_POST['rating'],
    'presentase_bonus' => $_POST['presentase_bonus'],
  ];

  $res = $ratingModel->insert($data);
  $message = $res['message'];

  if ($res['success']) {
    echo "<script>
                alert('{$message}');
                window.location.href = '?page=rating';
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
  <title>Tambah Rating</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <div class="container-fluid mt-4">
    <h5 class="mb-3 text-start">Silahkan Isi Terkait Rating Yang Akan Di Tambahkan :</h5>

    <?php if (!empty($message) && !$_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
      <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form action="" method="POST">
      <div class="row mb-3">
        <label for="rating" class="col-sm-2 col-form-label">Rating :</label>
        <div class="col-sm-9">
          <input type="number" step="0.01" id="rating" name="rating" class="form-control" required>
        </div>
      </div>

      <div class="row mb-3">
        <label for="presentase_bonus" class="col-sm-2 col-form-label">Presentase Bonus :</label>
        <div class="col-sm-9">
          <input type="number" step="0.01" id="presentase_bonus" name="presentase_bonus" class="form-control" required>
        </div>
      </div>

      <div class="row">
        <div class="offset-sm-2 col-sm-2">
          <button type="submit" class="btn btn-primary">Tambah Rating</button>
        </div>
      </div>
    </form>
  </div>
</body>

</html>