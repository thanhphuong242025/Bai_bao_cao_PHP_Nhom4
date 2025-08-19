<?php

class Database {
    private $host = "localhost";     
    private $db_name = "dat_tour_du_lich"; 
    private $username = "root";     
    private $password = "";          
    private $conn;                   

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
           
            error_log("Database connection error: " . $e->getMessage());
            die("Không thể kết nối cơ sở dữ liệu. Vui lòng thử lại sau.");
        }
        return $this->conn;
    }
}
