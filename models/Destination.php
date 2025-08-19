<?php
require_once __DIR__ . '/../config/Database.php';

class Destination {
    public $conn;
    private $table = 'destinations';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    public function getPopular($limit = 9) {
        $stmt = $this->conn->prepare("
            SELECT d.*, COUNT(tdm.tour_id) AS tour_count
            FROM {$this->table} d
            LEFT JOIN tour_destination_map tdm ON d.destination_id = tdm.destination_id
            GROUP BY d.destination_id
            ORDER BY tour_count DESC, d.destination_id DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll() {
        $sql = "SELECT 
                    destination_id AS id,
                    name,
                    image AS image,
                    created_at
                FROM destinations
                WHERE is_deleted = 0
                ORDER BY name";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($destinationId) {
        $sql = "SELECT * FROM {$this->table} WHERE destination_id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $destinationId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO {$this->table} (name, image) VALUES (:name, :image)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'name' => $data['name'],
            'image' => $data['image'] ?? null
        ]);
    }

    public function update($destinationId, $data) {
        $sql = "UPDATE {$this->table} SET name = :name, image = :image WHERE destination_id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'name' => $data['name'],
            'image' => $data['image'] ?? null,
            'id' => $destinationId
        ]);
    }

    public function delete($destinationId) {
        $sql = "UPDATE {$this->table} SET is_deleted = 1 WHERE destination_id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $destinationId]);
    }

    public function exists($name) {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE name = :name";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['name' => $name]);
        return $stmt->fetchColumn() > 0;
    }
}
?>
