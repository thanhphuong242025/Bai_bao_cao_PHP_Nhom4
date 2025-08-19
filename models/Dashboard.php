<?php
require_once __DIR__ . '/../config/Database.php';

class Dashboard {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getTotalUsers() {
        $sql = "SELECT COUNT(*) AS total FROM users";
        return (int)$this->conn->query($sql)->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getTotalTours() {
        $sql = "SELECT COUNT(*) AS total FROM tours";
        return (int)$this->conn->query($sql)->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getTotalBookings() {
        $sql = "SELECT COUNT(*) AS total 
                FROM bookings 
                WHERE is_deleted=0";
        return (int)$this->conn->query($sql)->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getTotalRevenue() {
        $sql = "SELECT SUM(total_amount) AS total_revenue
                FROM bookings
                WHERE status='confirmed'
                  AND payment_status='paid'
                  AND is_deleted=0";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return (float)($stmt->fetch(PDO::FETCH_ASSOC)['total_revenue'] ?? 0);
    }

    private function getMonthlyStats($table, $dateColumn, $conditions = '') {
        $currentYear = date('Y');
        $where = "WHERE YEAR($dateColumn) = :year";
        if (!empty($conditions)) {
            $where .= " AND $conditions";
        }

        $stmt = $this->conn->prepare("
            SELECT MONTH($dateColumn) AS month, COUNT(*) AS total
            FROM $table
            $where
            GROUP BY MONTH($dateColumn)
            ORDER BY MONTH($dateColumn)
        ");
        $stmt->execute(['year' => $currentYear]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $monthly = array_fill(1, 12, 0);
        foreach ($data as $row) {
            $monthly[(int)$row['month']] = (int)$row['total'];
        }
        return $monthly;
    }

    public function getUsersMonthly() {
        return $this->getMonthlyStats('users', 'created_at');
    }

    public function getToursMonthly() {
        return $this->getMonthlyStats('tours', 'created_at');
    }

    public function getBookingsMonthly() {
        return $this->getMonthlyStats('bookings', 'created_at', "status='confirmed' AND payment_status='paid' AND is_deleted=0");
    }

    public function getRevenueMonthly() {
        $currentYear = date('Y');
        $sql = "
            SELECT MONTH(created_at) AS month, SUM(total_amount) AS revenue
            FROM bookings
            WHERE YEAR(created_at) = :year
              AND status='confirmed'
              AND payment_status='paid'
              AND is_deleted=0
            GROUP BY MONTH(created_at)
            ORDER BY MONTH(created_at)
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['year' => $currentYear]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $monthly = array_fill(1, 12, 0);
        foreach ($data as $row) {
            $monthly[(int)$row['month']] = (float)$row['revenue'];
        }
        return $monthly;
    }
}
