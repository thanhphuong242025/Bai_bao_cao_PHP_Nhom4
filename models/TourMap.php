<?php
require_once __DIR__ . '/../config/Database.php';

class TourMap {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function saveDestinations($tour_id, $destination_ids) {
        file_put_contents(__DIR__.'/debug_dest.txt', print_r($destination_ids, true));
        $this->conn->prepare("DELETE FROM tour_destination_map WHERE tour_id=?")->execute([$tour_id]);
        $stmt = $this->conn->prepare("INSERT INTO tour_destination_map(tour_id,destination_id) VALUES(:tour_id,:destination_id)");
        foreach($destination_ids as $d) {
            $stmt->execute(['tour_id'=>$tour_id,'destination_id'=>$d]);
        }
    }

    public function saveCategories($tour_id, $category_ids) {
        $this->conn->prepare("DELETE FROM tour_category_map WHERE tour_id=?")->execute([$tour_id]);
        $stmt = $this->conn->prepare("INSERT INTO tour_category_map(tour_id,category_id) VALUES(:tour_id,:category_id)");
        foreach($category_ids as $c) {
            $stmt->execute(['tour_id'=>$tour_id,'category_id'=>$c]);
        }
    }

    public function getDestinations($tour_id) {
        $sql = "SELECT d.destination_id, d.name
                FROM tour_destination_map tdm
                JOIN destinations d ON tdm.destination_id = d.destination_id
                WHERE tdm.tour_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$tour_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategories($tour_id) {
        $sql = "SELECT c.category_id, c.name
                FROM tour_category_map tcm
                JOIN tour_categories c ON tcm.category_id = c.category_id
                WHERE tcm.tour_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$tour_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
