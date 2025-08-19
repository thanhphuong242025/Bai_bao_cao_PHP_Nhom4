<?php
require_once __DIR__ . '/../config/Database.php';

class TourImage {
    private $conn;
    private $table = "tour_images";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getByTour($tour_id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE tour_id = :tour_id");
        $stmt->execute(['tour_id' => $tour_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($tour_id, $image_url, $show = 0) {
        $stmt = $this->conn->prepare("
            INSERT INTO {$this->table} (tour_id, image_url, `show`) 
            VALUES (:tour_id, :image_url, :show)
        ");
        return $stmt->execute([
            'tour_id'   => $tour_id,
            'image_url' => $image_url,
            'show'      => $show
        ]);
    }

    public function deleteByTour($tour_id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE tour_id = :tour_id");
        return $stmt->execute(['tour_id' => $tour_id]);
    }
    public function delete($imageId) {
            $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE image_id=:id");
            return $stmt->execute(['id' => $imageId]);
        }

    public function unsetMain($tour_id) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET `show` = 0 WHERE tour_id = :tour_id AND `show` = 1");
        return $stmt->execute(['tour_id' => $tour_id]);
    }

    public function getMainImage($tour_id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE tour_id = :tour_id AND `show` = 1 LIMIT 1");
        $stmt->execute(['tour_id' => $tour_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getSubImages($tour_id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE tour_id = :tour_id AND `show` = 0");
        $stmt->execute(['tour_id' => $tour_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
