<?php
require_once __DIR__ . '/../config/Database.php';

class Booking {
    public $conn;
    private $table = "bookings";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $sql = "SELECT b.*, 
                       u.full_name, u.email, u.phone, u.address,
                       p.payment_method, p.amount AS payment_amount, p.status AS payment_status
                FROM bookings b
                JOIN users u ON b.user_id = u.user_id
                LEFT JOIN payments p ON b.booking_id = p.booking_id
                WHERE b.is_deleted = 0
                ORDER BY b.created_at DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getById($id) {
        $sql = "SELECT b.*, 
                       u.full_name, u.email, u.phone, u.address,
                       p.payment_method, p.amount AS payment_amount, p.status AS payment_status
                FROM bookings b
                JOIN users u ON b.user_id = u.user_id
                LEFT JOIN payments p ON b.booking_id = p.booking_id
                WHERE b.booking_id=:id AND b.is_deleted = 0";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByUser($userId) {
        $sql = "SELECT b.*,
                    bd.quantity, bd.price AS tour_price, t.name AS tour_name,
                    (SELECT image_url FROM tour_images ti WHERE ti.tour_id = t.tour_id LIMIT 1) AS tour_image,
                    p.payment_method, p.amount AS payment_amount, p.status AS payment_status
                FROM bookings b
                JOIN booking_details bd ON b.booking_id = bd.booking_id
                JOIN tours t ON bd.tour_id = t.tour_id
                LEFT JOIN payments p ON b.booking_id = p.booking_id
                WHERE b.user_id = :user_id
                ORDER BY b.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($user_id, $total_amount) {
        $sql = "INSERT INTO bookings (user_id, total_amount) VALUES (:user_id, :total_amount)";
        $stmt = $this->conn->prepare($sql);
        if($stmt->execute(['user_id'=>$user_id, 'total_amount'=>$total_amount])){
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function update($id, $status, $payment_status, $note) {
        $sql = "UPDATE bookings 
                SET status=:status, payment_status=:payment_status, note=:note
                WHERE booking_id=:id AND is_deleted = 0";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'status'=>$status,
            'payment_status'=>$payment_status,
            'note'=>$note,
            'id'=>$id
        ]);
    }

    public function softDelete($id) {
        $sql = "UPDATE bookings SET is_deleted = 1 WHERE booking_id=:id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id'=>$id]);
    }
}
