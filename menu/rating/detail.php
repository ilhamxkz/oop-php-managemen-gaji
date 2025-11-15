<?php
require_once __DIR__ . '/../../models/Rating.php';

$ratingModel = new Rating();

// 1) Validasi ID di query string
if (!isset($_GET['id'])) {
    echo "<script>
            alert('ID rating tidak ditemukan.');
            window.location.href='?page=rating';
          </script>";
    exit;
}
$id = (int) $_GET['id'];

// 2) Ambil data rating
$rating = $ratingModel->getById($id);
if (!$rating) {
    echo "<script>
            alert('Data rating tidak ditemukan.');
            window.location.href='?page=rating';
          </script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Detail Rating</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <div class="card shadow-lg bg-black">
      <div class="card-header border border-bottom-0 text-white">
        <h3 class="mb-0">Detail Rating</h3>
      </div>
      <div class="card-body border border-top-0 text-white">
        <div class="row justify-content-center">
          <div class="col-md-8 text-center">
            <p><strong>ID Rating :</strong> <?= htmlspecialchars($rating['id_rating']) ?></p>
            <p><strong>Rating :</strong> <?= htmlspecialchars($rating['rating']) ?></p>
            <p><strong>Presentase Bonus :</strong> <?= htmlspecialchars($rating['presentase_bonus']) ?></p>
          </div>
        </div>
      </div>
      <div class="card-footer text-end">
        <a href="?page=rating" class="btn btn-primary">Kembali</a>
      </div>
    </div>
  </div>
</body>
</html>
