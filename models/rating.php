<?php
require_once 'koneksi.php';

class Rating {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $query = "SELECT * FROM rating";
        $result = $this->conn->query($query);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM rating WHERE id_rating = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($data) {
        $stmt = $this->conn->prepare("INSERT INTO rating (rating, presentase_bonus) VALUES (?, ?)");
        $stmt->bind_param("ss", $data['rating'], $data['presentase_bonus']);
        $result = $stmt->execute();

        return [
            'success' => $result,
            'message' => $result ? 'Rating berhasil ditambahkan' : $stmt->error
        ];
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE rating SET rating=?, presentase_bonus=? WHERE id_rating=?");
        $stmt->bind_param("ssi", $data['rating'], $data['presentase_bonus'], $id);
        $result = $stmt->execute();

        return [
            'success' => $result,
            'message' => $result ? 'Rating berhasil diperbarui' : $stmt->error
        ];
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM rating WHERE id_rating = ?");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();

        return [
            'success' => $result,
            'message' => $result ? 'Rating berhasil dihapus' : $stmt->error
        ];
    }
}
