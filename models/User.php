<?php
require_once __DIR__ . '/../config/Database.php';

class User {
    public $conn;
    private $table = 'users';
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function findByUsernameOrEmail($ue) {
        $sql = "SELECT * FROM {$this->table} WHERE (username = :ue OR email = :ue) AND status = 'active' LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['ue' => $ue]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function exists($username, $email) {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE username = :username OR email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['username' => $username, 'email' => $email]);
        return $stmt->fetchColumn() > 0;
    }

    public function create($data) {
        $sql = "INSERT INTO {$this->table} 
                (username, email, password, full_name, phone, address, role_id, status, created_at, updated_at)
                VALUES 
                (:username, :email, :password, NULL, NULL, NULL, 2, 'active', NOW(), NOW())";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
    }

    public function getById($userId) {
        $sql = "SELECT user_id, username, email, full_name, phone, address, avatar, role_id, status, password
                FROM {$this->table} 
                WHERE user_id = :user_id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }



    public function updateInfo($userId, $full_name, $email, $phone, $address = null) {
        $sql = "UPDATE {$this->table} 
                SET full_name = :full_name, email = :email, phone = :phone, address = :address, updated_at = NOW()
                WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'full_name' => $full_name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'user_id' => $userId
        ]);
    }

    public function updatePassword($userId, $hashedPassword) {
        $sql = "UPDATE {$this->table} SET password = :password, updated_at = NOW() WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'password' => $hashedPassword,
            'user_id' => $userId
        ]);
    }
    public function getByIdWithPassword($userId) {
        $sql = "SELECT user_id, username, email, full_name, phone, address, password 
                FROM {$this->table} WHERE user_id = :user_id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function updateAvatar($userId, $avatarPath) {
        $sql = "UPDATE {$this->table} SET avatar = :avatar, updated_at = NOW() WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'avatar' => $avatarPath,
            'user_id' => $userId
        ]);
    }


}
