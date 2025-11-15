<?php
require_once __DIR__ . '/../../models/Rating.php';

$ratingModel = new Rating();

// 1) Pastikan ada ID di query string
if (!isset($_GET['id'])) {
    echo "<script>
            alert('ID rating tidak valid.');
            window.location.href='?page=rating';
          </script>";
    exit;
}
$id = (int) $_GET['id'];

// 2) Ambil data rating dari model
$rating = $ratingModel->getById($id);
if (!$rating) {
    echo "<script>
            alert('Data rating tidak ditemukan.');
            window.location.href='?page=rating';
          </script>";
    exit;
}

// 3) Tangani form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Validasi input angka
  if (!is_numeric($_POST['rating']) || !is_numeric($_POST['presentase_bonus'])) {
    $error = "Rating dan presentase bonus harus berupa angka.";
  } else {
    $data = [
      'rating'           => $_POST['rating'],
      'presentase_bonus' => $_POST['presentase_bonus'],
    ];
    $res = $ratingModel->update($id, $data);
    if ($res['success']) {
      echo "<script>
                    alert('{$res['message']}');
                    window.location.href='?page=rating';
                  </script>";
      exit;
    } else {
      $error = $res['message'];
    }
  }
}
                    ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Edit Rating</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container-fluid mt-4">
    <h5 class="mb-3 text-start">Silahkan Update Rating :</h5>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="row mb-3">
        <label for="rating" class="col-sm-2 col-form-label">Rating :</label>
        <div class="col-sm-9">
          <input
            type="number"
            step="0.01"
            id="rating"
            name="rating"
            class="form-control"
            required
            value="<?= htmlspecialchars($rating['rating']) ?>"
          >
        </div>
      </div>

      <div class="row mb-3">
        <label for="presentase_bonus" class="col-sm-2 col-form-label">Presentase Bonus :</label>
        <div class="col-sm-9">
          <input
            type="number"
            step="0.01"
            id="presentase_bonus"
            name="presentase_bonus"
            class="form-control"
            required
            value="<?= htmlspecialchars($rating['presentase_bonus']) ?>"
          >
        </div>
      </div>

      <div class="row">
        <div class="offset-sm-2 col-sm-2">
          <button type="submit" class="btn btn-primary">Simpan Rating</button>
        </div>
      </div>
    </form>
  </div>
</body>
</html>
