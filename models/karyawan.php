<?php
require_once 'koneksi.php';

class Karyawan {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $query = "SELECT k.id_karyawan, k.nama, k.divisi, k.alamat, k.jenis_kelamin, k.status, j.jabatan 
                  FROM karyawan k
                  JOIN jabatan j ON k.id_jabatan = j.id_jabatan";
        return $this->conn->query($query);
    }

    public function getAllJabatan() {
        return $this->conn->query("SELECT * FROM jabatan");
    }

    public function getAllRating() {
        return $this->conn->query("SELECT * FROM rating");
    }

    public function getById($id) {
        $query = "SELECT k.*, j.jabatan, r.rating 
                  FROM karyawan k
                  JOIN jabatan j ON k.id_jabatan = j.id_jabatan
                  JOIN rating r ON k.id_rating = r.id_rating
                  WHERE k.id_karyawan = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM karyawan WHERE id_karyawan = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function insert($data, $file) {
        $foto = '';
        if (!empty($file['foto']['name'])) {
            $foto_name = time() . '_' . basename($file['foto']['name']);
            $foto_tmp = $file['foto']['tmp_name'];
            $file_ext = strtolower(pathinfo($foto_name, PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($file_ext, $allowed_ext)) {
                return ['success' => false, 'message' => 'Format file tidak valid.'];
            }

            if (move_uploaded_file($foto_tmp, 'uploads/' . $foto_name)) {
                $foto = $foto_name;
            }
        }

        $stmt = $this->conn->prepare("INSERT INTO karyawan (id_jabatan, id_rating, nama, divisi, alamat, umur, jenis_kelamin, status, foto, created_at) 
                                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("iisssssss", 
            $data['id_jabatan'], 
            $data['id_rating'], 
            $data['nama'], 
            $data['divisi'], 
            $data['alamat'], 
            $data['umur'], 
            $data['jenis_kelamin'], 
            $data['status'], 
            $foto
        );
        $result = $stmt->execute();

        return ['success' => $result, 'message' => $result ? 'Berhasil tambah data' : $stmt->error];
    }

    public function update($id_karyawan, $data, $file) {
        $foto = $data['foto_lama']; // pakai default foto lama

        if (!empty($file['foto']['name'])) {
            $foto_name = time() . '_' . basename($file['foto']['name']);
            $foto_tmp = $file['foto']['tmp_name'];
            $file_type = mime_content_type($foto_tmp);

            if (!in_array($file_type, ['image/jpeg', 'image/png'])) {
                return ['success' => false, 'message' => 'Format gambar tidak valid!'];
            }

            if (move_uploaded_file($foto_tmp, 'uploads/' . $foto_name)) {
                $foto = $foto_name;
            }
        }

        $stmt = $this->conn->prepare("UPDATE karyawan SET id_jabatan=?, id_rating=?, nama=?, divisi=?, alamat=?, umur=?, jenis_kelamin=?, status=?, foto=? WHERE id_karyawan=?");
        $stmt->bind_param("iisssssssi", 
            $data['id_jabatan'], 
            $data['id_rating'], 
            $data['nama'], 
            $data['divisi'], 
            $data['alamat'], 
            $data['umur'], 
            $data['jenis_kelamin'], 
            $data['status'], 
            $foto,
            $id_karyawan
        );

        $result = $stmt->execute();
        return ['success' => $result, 'message' => $result ? 'Data berhasil diperbarui' : $stmt->error];
    }
}

