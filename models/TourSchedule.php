<?php
require_once __DIR__ . '/../config/Database.php';

class TourSchedule {
    private $conn;
    private $table = "tour_schedules";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getByTour($tour_id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE tour_id = :tour_id ORDER BY day_number ASC");
        $stmt->execute(['tour_id' => $tour_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($tour_id, $day_number, $title, $content) {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table}(tour_id, day_number, title, content) 
             VALUES(:tour_id, :day_number, :title, :content)"
        );
        return $stmt->execute([
            'tour_id'    => $tour_id,
            'day_number' => $day_number,
            'title'      => $title,
            'content'    => $content
        ]);
    }

    public function deleteByTour($tour_id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE tour_id=:tour_id");
        return $stmt->execute(['tour_id'=>$tour_id]);
    }

    public function update($schedule_id, $day_number, $title, $content) {
        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} 
             SET day_number=:day_number, title=:title, content=:content 
             WHERE schedule_id=:schedule_id"
        );
        return $stmt->execute([
            'day_number'   => $day_number,
            'title'        => $title,
            'content'      => $content,
            'schedule_id'  => $schedule_id
        ]);
    }
}
