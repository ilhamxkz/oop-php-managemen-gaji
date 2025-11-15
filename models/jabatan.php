<?php
require_once 'koneksi.php';

class Jabatan {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $query = "SELECT * FROM jabatan";
        $result = $this->conn->query($query);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM jabatan WHERE id_jabatan = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($data) {
        $stmt = $this->conn->prepare("INSERT INTO jabatan (jabatan, gaji_pokok, tunjangan, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sii", $data['jabatan'], $data['gaji_pokok'], $data['tunjangan']);
        $result = $stmt->execute();

        return [
            'success' => $result,
            'message' => $result ? 'Jabatan berhasil ditambahkan' : $stmt->error
        ];
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE jabatan SET jabatan=?, gaji_pokok=?, tunjangan=? WHERE id_jabatan=?");
        $stmt->bind_param("siii", $data['jabatan'], $data['gaji_pokok'], $data['tunjangan'], $id);
        $result = $stmt->execute();

        return [
            'success' => $result,
            'message' => $result ? 'Jabatan berhasil diperbarui' : $stmt->error
        ];
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM jabatan WHERE id_jabatan = ?");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();

        return [
            'success' => $result,
            'message' => $result ? 'Jabatan berhasil dihapus' : $stmt->error
        ];
    }
}
