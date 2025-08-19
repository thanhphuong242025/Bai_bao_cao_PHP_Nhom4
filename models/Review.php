<?php
require_once __DIR__ . '/../config/Database.php';

class Review {
    public $conn;
    private $table = "reviews";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function add($tour_id, $user_id, $rating, $comment) {
        $sql = "INSERT INTO {$this->table} (tour_id, user_id, rating, comment, status, created_at)
                VALUES (:tour_id, :user_id, :rating, :comment, 'visible', NOW())";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'tour_id' => $tour_id,
            'user_id' => $user_id,
            'rating'  => $rating,
            'comment' => $comment
        ]);
    }

    public function getByTourAndUser($tour_id, $user_id) {
        $sql = "SELECT * FROM {$this->table} WHERE tour_id=:tour_id AND user_id=:user_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['tour_id'=>$tour_id,'user_id'=>$user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByTour($tour_id, $limit=10) {
        $sql = "SELECT r.*, u.full_name, u.username, u.avatar
                FROM {$this->table} r
                LEFT JOIN users u ON r.user_id = u.user_id
                WHERE r.tour_id=:tour_id AND r.status='visible'
                ORDER BY r.created_at DESC
                LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':tour_id', $tour_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAvgRating($tour_id) {
        $sql = "SELECT ROUND(AVG(rating),1) AS avg_rating
                FROM {$this->table} 
                WHERE tour_id=:tour_id AND status='visible'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['tour_id'=>$tour_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (float)$row['avg_rating'] : 0;
    }
}
