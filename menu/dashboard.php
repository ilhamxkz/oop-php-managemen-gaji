<?php
require_once __DIR__ . '/../koneksi.php';

$db = new Database();
$conn = $db->getConnection();

// Hitung total karyawan
$totalKaryawan = $conn->query("SELECT COUNT(*) as total FROM karyawan")->fetch_assoc()['total'];

// Hitung total jabatan
$totalJabatan = $conn->query("SELECT COUNT(*) as total FROM jabatan")->fetch_assoc()['total'];

// Hitung total lembur (jam)
$totalLembur = $conn->query("SELECT SUM(lama_lembur) as total FROM gaji")->fetch_assoc()['total'];
$totalLembur = $totalLembur ? $totalLembur : 0;

// Hitung total gaji yang sudah dibayarkan
$totalGaji = $conn->query("SELECT SUM(total_pendapatan) as total FROM gaji")->fetch_assoc()['total'];
$totalGaji = $totalGaji ? $totalGaji : 0;

// Ambil 8 karyawan terbaru (termasuk foto)
$queryKaryawan = "
    SELECT k.id_karyawan, k.nama, k.divisi, j.jabatan, k.jenis_kelamin, k.status, k.foto, k.created_at
    FROM karyawan k
    JOIN jabatan j ON k.id_jabatan = j.id_jabatan
    ORDER BY k.created_at DESC
    LIMIT 8
";
$karyawanTerbaru = $conn->query($queryKaryawan);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
 
</head>

<body>
    <div class="m-0 p-0 mt-5 bg-black">
        <!-- Statistik Karyawan -->
        <div class="row text-center g-4 ">
            <div class="col-md-3 bg">
                <div class="card shadow p-3 bg-black border">
                    <i class="fas fa-users fa-3x text-primary"></i>
                    <h5 class="mt-3 text-light">Total Karyawan</h5>
                    <p class="fw-bold text-dark-emphasis"><?= $totalKaryawan ?> Orang</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow p-3 bg-black border">
                    <i class="fas fa-briefcase fa-3x text-success"></i>
                    <h5 class="mt-3 text-light">Total Jabatan</h5>
                    <p class="fw-bold text-dark-emphasis"><?= $totalJabatan ?> Jabatan</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow p-3 bg-black border">
                    <i class="fas fa-money-bill-wave fa-3x text-warning"></i>
                    <h5 class="mt-3 text-light">Total Gaji Dibayarkan</h5>
                    <p class="fw-bold text-dark-emphasis">Rp <?= number_format($totalGaji, 0, ',', '.') ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow p-3 bg-black border">
                    <i class="fas fa-clock fa-3x text-danger"></i>
                    <h5 class="mt-3 text-light">Total Lembur</h5>
                    <p class="fw-bold text-dark-emphasis"><?= $totalLembur ?> Jam</p>
                </div>
            </div>
        </div>

        <!-- Karyawan Terbaru -->
        <div class="mt-5">
            <div class="card shadow bg-black">
                <div class="m-0 p-3 bg-black text-white border-bottom border-top">
                    <h5 class="mb-0"><i class="fas fa-user-clock "></i>Karyawan Terbaru</h5>
                </div>
                <div class="card-body ">
                    <div class="row g-4">
                        <?php if ($karyawanTerbaru->num_rows > 0): ?>
                            <?php while ($row = $karyawanTerbaru->fetch_assoc()): ?>
                                <?php
                                $fotoPath = !empty($row['foto']) && file_exists(__DIR__ . '/../uploads/' . $row['foto'])
                                    ? 'uploads/' . htmlspecialchars($row['foto'])
                                    : 'uploads/default.jpg';
                                ?>
                                <div class="col-md-3">
                                    <div class="card employee-card shadow-sm bg-black border text-white">
                                        <img src="<?= $fotoPath ?>">
                                        <div class="employee-info text-center">
                                            <h6><?= htmlspecialchars($row['nama']) ?></h6>
                                            <p><strong><?= htmlspecialchars($row['jabatan']) ?></strong></p>
                                            <p><?= htmlspecialchars($row['divisi']) ?></p>
                                            <p class="text-muted small mb-0">
                                                Ditambahkan: <?= date('d M Y', strtotime($row['created_at'])) ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-center text-muted">Belum ada data karyawan</p>
                        <?php endif; ?>
                    </div>
                    <div class="text-center mt-3">
                        <a href="?page=karyawan" class="btn btn-primary btn-sm">Lihat Semua Karyawan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
