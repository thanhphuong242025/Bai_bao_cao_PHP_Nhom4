<?php
require_once __DIR__ . '/../config/Database.php';

class Contact {
    public $conn;
    private $table = "contacts";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllUnread() {
        $sql = "SELECT * FROM {$this->table} WHERE status='new' ORDER BY created_at DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE contact_id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status) {
        $sql = "UPDATE {$this->table} SET status=:status WHERE contact_id=:id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['status'=>$status, 'id'=>$id]);
    }
    
    public function add($data) {
        $sql = "INSERT INTO contacts (name, email, phone, message) 
                VALUES (:name, :email, :phone, :message)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'message' => $data['message']
        ]);
    }
}
