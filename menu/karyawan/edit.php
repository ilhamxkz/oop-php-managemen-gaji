<?php
require_once __DIR__ . '/../../models/karyawan.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'id_jabatan' => $_POST['id_jabatan'],
        'id_rating' => $_POST['id_rating'],
        'nama' => $_POST['nama'],
        'divisi' => $_POST['divisi'],
        'alamat' => $_POST['alamat'],
        'umur' => $_POST['umur'],
        'jenis_kelamin' => $_POST['jenis_kelamin'],
        'status' => $_POST['status'],
        'foto_lama' => $_POST['foto_lama'], // Menyimpan nama foto lama
    ];

    $karyawan = new Karyawan();
    $result = $karyawan->update($_GET['id'], $data, $_FILES);

    if ($result['success']) {
        echo "<script>alert('Karyawan berhasil diperbarui!'); window.location.href = '?page=karyawan';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan: " . $result['message'] . "');</script>";
    }
}

// Mengambil data karyawan berdasarkan ID
$karyawan = new Karyawan();
$karyawanData = $karyawan->getById($_GET['id']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Karyawan</title>
</head>
<body>
    <div class="container-fluid">
        <form action="" method="POST" enctype="multipart/form-data">
            <h5 class="text-start my-3 py-2">Silahkan Edit Data Karyawan :</h5>
            
            <!-- Form Jabatan -->
            <div class="row mb-3">
                <label for="id_jabatan" class="col-sm-2 col-form-label text-start text-md-end">Jabatan :</label>
                <div class="col-sm-9">
                    <select class="form-select" id="id_jabatan" name="id_jabatan" required>
                        <option value="">-- Pilih Jabatan --</option>
                        <?php
                        $result = $karyawan->getAllJabatan();
                        while ($row = $result->fetch_assoc()) {
                            $selected = $row['id_jabatan'] == $karyawanData['id_jabatan'] ? 'selected' : '';
                            echo "<option value='" . $row['id_jabatan'] . "' $selected>" . $row['jabatan'] . "</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <!-- Form Rating -->
            <div class="row mb-3">
                <label for="id_rating" class="col-sm-2 col-form-label text-start text-md-end">Rating :</label>
                <div class="col-sm-9">
                    <select class="form-select" id="id_rating" name="id_rating" required>
                        <option value="">-- Pilih Rating --</option>
                        <?php
                        $result = $karyawan->getAllRating();
                        while ($row = $result->fetch_assoc()) {
                            $selected = $row['id_rating'] == $karyawanData['id_rating'] ? 'selected' : '';
                            echo "<option value='" . $row['id_rating'] . "' $selected>" . $row['rating'] . "</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <!-- Form Nama -->
            <div class="row mb-3">
                <label for="nama" class="col-sm-2 col-form-label text-start text-md-end">Nama Karyawan :</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $karyawanData['nama']; ?>" required>
                </div>
            </div>

            <!-- Form Divisi -->
            <div class="row mb-3">
                <label for="divisi" class="col-sm-2 col-form-label text-start text-md-end">Divisi :</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" id="divisi" name="divisi" value="<?php echo $karyawanData['divisi']; ?>" required>
                </div>
            </div>

            <!-- Form Alamat -->
            <div class="row mb-3">
                <label for="alamat" class="col-sm-2 col-form-label text-start text-md-end">Alamat :</label>
                <div class="col-sm-9">
                    <textarea class="form-control" id="alamat" name="alamat" rows="1" required><?php echo $karyawanData['alamat']; ?></textarea>
                </div>
            </div>

            <!-- Form Umur -->
            <div class="row mb-3">
                <label for="umur" class="col-sm-2 col-form-label text-start text-md-end">Umur :</label>
                <div class="col-sm-9">
                    <input type="number" class="form-control" id="umur" name="umur" value="<?php echo $karyawanData['umur']; ?>" required>
                </div>
            </div>

            <!-- Form Jenis Kelamin -->
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label text-start text-md-end">Jenis Kelamin :</label>
                <div class="col-sm-3 text-start">
                    <div class="form-check form-check-inline">
                        <input type="radio" id="laki" name="jenis_kelamin" value="Laki-laki" class="form-check-input" <?php echo ($karyawanData['jenis_kelamin'] == 'Laki-laki' ? 'checked' : ''); ?> required>
                        <label for="laki" class="form-check-label">Laki-laki</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" id="perempuan" name="jenis_kelamin" value="Perempuan" class="form-check-input" <?php echo ($karyawanData['jenis_kelamin'] == 'Perempuan' ? 'checked' : ''); ?> required>
                        <label for="perempuan" class="form-check-label">Perempuan</label>
                    </div>
                </div>
            </div>

            <!-- Form Status -->
            <div class="row mb-3">
                <label for="status" class="col-sm-2 col-form-label text-start text-md-end">Status :</label>
                <div class="col-sm-9">
                    <select class="form-select" id="status" name="status" required>
                        <option value="Aktif" <?php echo ($karyawanData['status'] == 'Aktif' ? 'selected' : ''); ?>>Aktif</option>
                        <option value="Tidak Aktif" <?php echo ($karyawanData['status'] == 'Tidak Aktif' ? 'selected' : ''); ?>>Tidak Aktif</option>
                    </select>
                </div>
            </div>

            <!-- Form Foto (jika ada) -->
            <div class="row mb-3">
                <label for="foto" class="col-sm-2 col-form-label text-start text-md-end">Foto ( UK 4 : 3) :</label>
                <div class="col-sm-9 text-start">
                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                    <input type="hidden" name="foto_lama" value="<?php echo $karyawanData['foto']; ?>"> <!-- Menyimpan nama foto lama -->
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="row">
                <div class="offset-sm-2 col-sm-2 text-start text-md-end">
                    <button type="submit" class="btn btn-primary">Update Karyawan</button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
