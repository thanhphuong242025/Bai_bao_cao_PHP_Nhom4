<?php
require_once __DIR__ . '/../config/Database.php';

class TourCategory {
    private $conn;
    private $table = 'tour_categories';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $sql = "SELECT * FROM {$this->table} WHERE is_deleted = 0";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($categoryId) {
        $sql = "SELECT * FROM {$this->table} WHERE category_id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $categoryId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO {$this->table} (name) VALUES (:name)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'name' => $data['name']
        ]);
    }

    public function update($categoryId, $data) {
        $sql = "UPDATE {$this->table} SET name = :name WHERE category_id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'name' => $data['name'],
            'id'   => $categoryId
        ]);
    }

    public function delete($categoryId) {
        $sql = "UPDATE {$this->table} SET is_deleted = 1 WHERE category_id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $categoryId]);
    }

    public function exists($name) {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE name = :name AND is_deleted = 0";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['name' => $name]);
        return $stmt->fetchColumn() > 0;
    }
}
