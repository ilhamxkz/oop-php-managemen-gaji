<?php
require_once 'koneksi.php';

class Gaji {
    private $conn;

    public function __construct($db) {
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $query = "SELECT g.*, k.nama 
                  FROM gaji g 
                  LEFT JOIN karyawan k ON g.id_karyawan = k.id_karyawan 
                  ORDER BY g.created_at DESC";
        $result = $this->conn->query($query);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function delete($id) {
        $query = "DELETE FROM gaji WHERE id_gaji = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return ['status' => true, 'message' => 'Gaji berhasil dihapus!'];
        } else {
            return ['status' => false, 'message' => 'Gagal menghapus gaji.'];
        }
    }


    public function hitungGaji($data) {
        $id_karyawan = $data['id_karyawan'];
        $id_lembur = $data['id_lembur'];
        $lama_lembur = $data['lama_lembur'];
        $periode = $data['periode'];

        $query = "SELECT 
                    j.gaji_pokok, 
                    j.tunjangan, 
                    r.presentase_bonus, 
                    l.tarif
                  FROM karyawan k
                  JOIN jabatan j ON k.id_jabatan = j.id_jabatan
                  JOIN rating r ON k.id_rating = r.id_rating
                  JOIN lembur l ON l.id_lembur = ?
                  WHERE k.id_karyawan = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $id_lembur, $id_karyawan);
        $stmt->execute();
        $result = $stmt->get_result();
        $gaji = $result->fetch_assoc();

        if (!$gaji) return false;

        $gaji_pokok = $gaji['gaji_pokok'];
        $tunjangan = $gaji['tunjangan'];
        $presentase_bonus = $gaji['presentase_bonus'];
        $tarif_lembur = $gaji['tarif'];

        $total_lembur = $lama_lembur * $tarif_lembur;
        $total_bonus = $gaji_pokok * $presentase_bonus;
        $total_tunjangan = $tunjangan;
        $total_pendapatan = $gaji_pokok + $total_lembur + $total_bonus + $total_tunjangan;

        $insert = "INSERT INTO gaji 
                    (id_karyawan, id_lembur, lama_lembur, total_lembur, total_bonus, total_tunjangan, total_pendapatan, periode, created_at) 
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $this->conn->prepare($insert);
        $stmt->bind_param("iiidddds", $id_karyawan, $id_lembur, $lama_lembur, $total_lembur, $total_bonus, $total_tunjangan, $total_pendapatan, $periode);

        return $stmt->execute();
    }

    public function updateGaji($id, $id_karyawan, $id_lembur, $lama_lembur, $periode)
    {
        // Ambil data gaji pokok, tunjangan, bonus, tarif lembur
        $query = "SELECT j.gaji_pokok, j.tunjangan, r.presentase_bonus, l.tarif
              FROM karyawan k
              JOIN jabatan j ON k.id_jabatan = j.id_jabatan
              JOIN rating r ON k.id_rating = r.id_rating
              JOIN lembur l ON l.id_lembur = ?
              WHERE k.id_karyawan = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $id_lembur, $id_karyawan);
        $stmt->execute();
        $result = $stmt->get_result();
        $gajiData = $result->fetch_assoc();

        if (!$gajiData) return false;

        // Hitung total
        $total_lembur     = $lama_lembur * $gajiData['tarif'];
        $total_bonus      = $gajiData['gaji_pokok'] * $gajiData['presentase_bonus'];
        $total_tunjangan  = $gajiData['tunjangan'];
        $total_pendapatan = $gajiData['gaji_pokok'] + $total_lembur + $total_bonus + $total_tunjangan;

        // Siapkan data update
        $updateData = [
            'id_karyawan'     => $id_karyawan,
            'id_lembur'       => $id_lembur,
            'lama_lembur'     => $lama_lembur,
            'total_lembur'    => $total_lembur,
            'total_bonus'     => $total_bonus,
            'total_tunjangan' => $total_tunjangan,
            'total_pendapatan' => $total_pendapatan,
            'periode'         => $periode
        ];

        return $this->update($id, $updateData); // panggil method update() yang sudah ada
    }


    public function getById($id) {
        $query = "SELECT * FROM gaji WHERE id_gaji = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id, $data) {
        $query = "UPDATE gaji SET 
                    id_karyawan = ?, 
                    id_lembur = ?, 
                    lama_lembur = ?, 
                    total_lembur = ?, 
                    total_bonus = ?, 
                    total_tunjangan = ?, 
                    total_pendapatan = ?, 
                    periode = ? 
                  WHERE id_gaji = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "iiidddssi",
            $data['id_karyawan'],
            $data['id_lembur'],
            $data['lama_lembur'],
            $data['total_lembur'],
            $data['total_bonus'],
            $data['total_tunjangan'],
            $data['total_pendapatan'],
            $data['periode'],
            $id
        );

        return $stmt->execute();
    }

    public function getDetailById($id) {
        $query = "SELECT 
                    g.*, 
                    k.nama, k.status, k.foto,
                    j.jabatan, j.gaji_pokok, j.tunjangan,
                    r.rating, r.presentase_bonus,
                    l.tarif
                  FROM gaji g
                  JOIN karyawan k ON g.id_karyawan = k.id_karyawan
                  JOIN jabatan j ON k.id_jabatan = j.id_jabatan
                  JOIN rating r ON k.id_rating = r.id_rating
                  JOIN lembur l ON g.id_lembur = l.id_lembur
                  WHERE g.id_gaji = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
?>
