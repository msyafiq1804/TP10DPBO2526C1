<?php
class PelangganModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM pelanggan ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM pelanggan WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($nama_pelanggan, $no_hp) {
        $stmt = $this->conn->prepare("INSERT INTO pelanggan (nama_pelanggan, no_hp) VALUES (?, ?)");
        return $stmt->execute([$nama_pelanggan, $no_hp]);
    }

    public function update($id, $nama_pelanggan, $no_hp) {
        $stmt = $this->conn->prepare("UPDATE pelanggan SET nama_pelanggan = ?, no_hp = ? WHERE id = ?");
        return $stmt->execute([$nama_pelanggan, $no_hp, $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM pelanggan WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
