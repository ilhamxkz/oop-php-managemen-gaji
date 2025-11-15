<?php
require_once 'koneksi.php';

class Lembur {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    /** Ambil semua data lembur */
    public function getAll() {
        $query = "SELECT * FROM lembur";
        $result = $this->conn->query($query);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    /** Ambil satu baris berdasar ID */
    public function getById(int $id) {
        $stmt = $this->conn->prepare("SELECT * FROM lembur WHERE id_lembur = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /** Insert data baru */
    public function insert(array $data) {
        $stmt = $this->conn->prepare("INSERT INTO lembur (tarif) VALUES (?)");
        $stmt->bind_param("d", $data['tarif']);
        $ok = $stmt->execute();
        return [
            'success' => $ok,
            'message' => $ok ? 'Lembur berhasil ditambahkan' : $stmt->error
        ];
    }

    /** Update data */
    public function update(int $id, array $data) {
        $stmt = $this->conn->prepare("UPDATE lembur SET tarif = ? WHERE id_lembur = ?");
        $stmt->bind_param("di", $data['tarif'], $id);
        $ok = $stmt->execute();
        return [
            'success' => $ok,
            'message' => $ok ? 'Lembur berhasil diperbarui' : $stmt->error
        ];
    }

    /** Hapus data */
    public function delete(int $id) {
        $stmt = $this->conn->prepare("DELETE FROM lembur WHERE id_lembur = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        return [
            'success' => $ok,
            'message' => $ok ? 'Lembur berhasil dihapus' : $stmt->error
        ];
    }
}
