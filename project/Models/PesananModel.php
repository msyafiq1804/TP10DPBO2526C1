<?php
class PesananModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $sql = "SELECT p.*, pl.nama_pelanggan, m.nama_menu, m.harga, (p.jumlah * m.harga) AS total_harga
                FROM pesanan p
                JOIN pelanggan pl ON p.id_pelanggan = pl.id
                JOIN menu m ON p.id_menu = m.id
                ORDER BY p.id ASC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM pesanan WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($id_pelanggan, $id_menu, $jumlah, $tanggal_pesan) {
        $sql = "INSERT INTO pesanan (id_pelanggan, id_menu, jumlah, tanggal_pesan) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id_pelanggan, $id_menu, $jumlah, $tanggal_pesan]);
    }

    public function update($id, $id_pelanggan, $id_menu, $jumlah, $tanggal_pesan) {
        $sql = "UPDATE pesanan SET id_pelanggan = ?, id_menu = ?, jumlah = ?, tanggal_pesan = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id_pelanggan, $id_menu, $jumlah, $tanggal_pesan, $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM pesanan WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
