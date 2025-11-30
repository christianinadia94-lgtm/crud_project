<?php
require_once "Database.php";

class ProductRepository {
    private $db;

    public function __construct() {
        $this->db = (new Database())->conn;
    }

    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM products");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO products (name, category, price, stock, image_path, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$data['name'], $data['category'], $data['price'], $data['stock'], $data['image_path'], $data['status']]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE products SET name=?, category=?, price=?, stock=?, image_path=?, status=? WHERE id=?");
        $stmt->execute([$data['name'], $data['category'], $data['price'], $data['stock'], $data['image_path'], $data['status'], $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id=?");
        $stmt->execute([$id]);
    }
}
