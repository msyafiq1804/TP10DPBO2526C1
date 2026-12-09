<?php
class KategoriModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM kategori ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM kategori WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($nama_kategori, $deskripsi) {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)");
        return $stmt->execute([$nama_kategori, $deskripsi]);
    }

    public function update($id, $nama_kategori, $deskripsi) {
        $stmt = $this->conn->prepare("UPDATE kategori SET nama_kategori = ?, deskripsi = ? WHERE id = ?");
        return $stmt->execute([$nama_kategori, $deskripsi, $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM kategori WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
