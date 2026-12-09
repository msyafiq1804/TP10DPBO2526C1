<?php
class MenuModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $sql = "SELECT m.*, k.nama_kategori 
                FROM menu m 
                JOIN kategori k ON m.id_kategori = k.id 
                ORDER BY m.id ASC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM menu WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($id_kategori, $nama_menu, $harga) {
        $stmt = $this->conn->prepare("INSERT INTO menu (id_kategori, nama_menu, harga) VALUES (?, ?, ?)");
        return $stmt->execute([$id_kategori, $nama_menu, $harga]);
    }

    public function update($id, $id_kategori, $nama_menu, $harga) {
        $stmt = $this->conn->prepare("UPDATE menu SET id_kategori = ?, nama_menu = ?, harga = ? WHERE id = ?");
        return $stmt->execute([$id_kategori, $nama_menu, $harga, $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM menu WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
