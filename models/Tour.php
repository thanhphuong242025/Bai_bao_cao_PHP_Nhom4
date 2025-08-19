<?php
require_once __DIR__ . '/../config/Database.php';

class Tour {
    public $conn;
    private $table = "tours";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getLastInsertId() {
        return $this->conn->lastInsertId();
    }

    public function getAllWithRelations($filters = []) {
        $sql = "SELECT t.tour_id, t.name, t.price, t.departure, t.departure_date, t.end_date, t.quantity, t.status,
                    (SELECT GROUP_CONCAT(d.name SEPARATOR ', ')
                        FROM tour_destination_map tdm
                        JOIN destinations d ON tdm.destination_id = d.destination_id
                        WHERE tdm.tour_id = t.tour_id) AS destinations,
                    (SELECT GROUP_CONCAT(tc.name SEPARATOR ', ')
                        FROM tour_category_map tcm
                        JOIN tour_categories tc ON tcm.category_id = tc.category_id
                        WHERE tcm.tour_id = t.tour_id) AS categories,
                    (SELECT image_url
                        FROM tour_images ti
                        WHERE ti.tour_id = t.tour_id AND ti.show='1'
                        LIMIT 1) AS image_url,
                    (SELECT ROUND(AVG(r.rating),1)
                        FROM reviews r
                        WHERE r.tour_id = t.tour_id AND r.status='visible') AS avg_rating
                FROM {$this->table} t
                WHERE t.is_deleted = 0 AND t.status='active'";

        $params = [];

        if(!empty($filters['destination'])){
            $sql .= " AND EXISTS (
                        SELECT 1 FROM tour_destination_map tdm 
                        WHERE tdm.tour_id = t.tour_id AND tdm.destination_id = :destination
                    )";
            $params[':destination'] = $filters['destination'];
        }

        if(!empty($filters['price_range'])) {
            switch($filters['price_range']) {
                case '1': $sql .= " AND t.price <= 2500000"; break;
                case '2': $sql .= " AND t.price BETWEEN 2500000 AND 5000000"; break;
                case '3': $sql .= " AND t.price > 5000000"; break;
            }
        }

        if(!empty($filters['category'])) {
            $sql .= " AND EXISTS (
                        SELECT 1 FROM tour_category_map tcm 
                        WHERE tcm.tour_id = t.tour_id AND tcm.category_id = :category
                    )";
            $params[':category'] = $filters['category'];
        }

        switch($filters['sort'] ?? ''){
            case 'price_asc': $sql .= " ORDER BY t.price ASC"; break;
            case 'price_desc': $sql .= " ORDER BY t.price DESC"; break;
            case 'rating_desc': $sql .= " ORDER BY avg_rating DESC"; break;
            case 'date_asc': $sql .= " ORDER BY t.departure_date ASC"; break;
            default: $sql .= " ORDER BY t.created_at DESC";
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getByDestination($destinationId) {
        $sql = "SELECT t.*, ti.image_url
                FROM tours t
                INNER JOIN tour_destination_map m ON t.tour_id = m.tour_id
                LEFT JOIN tour_images ti ON ti.tour_id = t.tour_id
                WHERE m.destination_id = :destination_id 
                AND t.is_deleted = 0 
                AND t.status = 'active'
                GROUP BY t.tour_id
                ORDER BY t.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':destination_id' => $destinationId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLatestTours($limit = 8) {
        $sql = "SELECT t.tour_id, t.name, t.price, t.departure, t.departure_date, t.end_date, t.quantity, t.status,
                    (SELECT GROUP_CONCAT(d.name SEPARATOR ', ')
                        FROM tour_destination_map tdm
                        JOIN destinations d ON tdm.destination_id = d.destination_id
                        WHERE tdm.tour_id = t.tour_id) AS destinations,
                    (SELECT image_url
                        FROM tour_images ti
                        WHERE ti.tour_id = t.tour_id AND ti.show='1'
                        LIMIT 1) AS image_url,
                    (SELECT ROUND(AVG(r.rating),1)
                        FROM reviews r
                        WHERE r.tour_id = t.tour_id AND r.status='visible') AS avg_rating
                FROM {$this->table} t
                WHERE t.is_deleted = 0 AND t.status='active'
                ORDER BY t.created_at DESC
                LIMIT :limit";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getTopBooked($limit = 8) {
        $sql = "SELECT t.tour_id, t.name, t.price,
                    (SELECT GROUP_CONCAT(d.name SEPARATOR ', ')
                    FROM tour_destination_map tdm
                    JOIN destinations d ON tdm.destination_id = d.destination_id
                    WHERE tdm.tour_id = t.tour_id) AS destinations,
                    (SELECT image_url
                    FROM tour_images ti
                    WHERE ti.tour_id = t.tour_id AND ti.show='1'
                    LIMIT 1) AS image_url,
                    (SELECT SUM(bd.quantity) 
                    FROM booking_details bd
                    JOIN bookings b ON bd.booking_id = b.booking_id
                    WHERE bd.tour_id = t.tour_id AND b.status='paid') AS booked_count
                FROM {$this->table} t
                WHERE t.is_deleted = 0 AND t.status='active'
                ORDER BY booked_count DESC
                LIMIT :limit";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFiveStarReviews($limit = 3) {
        $sql = "SELECT r.comment, u.full_name AS customer_name
                FROM reviews r
                JOIN users u ON r.user_id = u.user_id
                WHERE r.status='visible' AND r.rating=5
                ORDER BY r.created_at DESC
                LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchTours($filters = []) {
        $sql = "SELECT t.tour_id, t.name, t.price, t.departure, t.departure_date, t.end_date, t.quantity, t.status,
                    (SELECT GROUP_CONCAT(d.name SEPARATOR ', ')
                    FROM tour_destination_map tdm
                    JOIN destinations d ON tdm.destination_id = d.destination_id
                    WHERE tdm.tour_id = t.tour_id) AS destinations,
                    (SELECT image_url
                    FROM tour_images ti
                    WHERE ti.tour_id = t.tour_id AND ti.show='1'
                    LIMIT 1) AS image_url,
                    (SELECT ROUND(AVG(r.rating),1)
                    FROM reviews r
                    WHERE r.tour_id = t.tour_id AND r.status='visible') AS avg_rating
                FROM tours t
                WHERE t.is_deleted = 0 AND t.status='active'";

        $params = [];

        if(!empty($filters['destination'])) {
            $sql .= " AND EXISTS (
                        SELECT 1 FROM tour_destination_map tdm 
                        WHERE tdm.tour_id = t.tour_id AND tdm.destination_id = :destination
                    )";
            $params[':destination'] = $filters['destination'];
        }

        if(!empty($filters['departure_date'])) {
            $sql .= " AND t.departure_date >= :departure_date";
            $params[':departure_date'] = $filters['departure_date'];
        }

        if(!empty($filters['price_range'])) {
            switch($filters['price_range']) {
                case '1': $sql .= " AND t.price < 2000000"; break;
                case '2': $sql .= " AND t.price BETWEEN 2000000 AND 5000000"; break;
                case '3': $sql .= " AND t.price > 5000000"; break;
            }
        }

        switch($filters['sort'] ?? '') {
            case 'price_asc': $sql .= " ORDER BY t.price ASC"; break;
            case 'price_desc': $sql .= " ORDER BY t.price DESC"; break;
            case 'rating_desc': $sql .= " ORDER BY avg_rating DESC"; break;
            case 'date_asc': $sql .= " ORDER BY t.departure_date ASC"; break;
            default: $sql .= " ORDER BY t.created_at DESC";
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getByIdWithRelations($tour_id) {
        $sql = "SELECT t.tour_id, t.name, t.description, t.price, t.departure, t.departure_date, t.end_date, t.quantity, t.status,
                    (SELECT GROUP_CONCAT(d.name SEPARATOR ', ')
                    FROM tour_destination_map tdm
                    JOIN destinations d ON tdm.destination_id = d.destination_id
                    WHERE tdm.tour_id = t.tour_id) AS destinations,
                    (SELECT image_url
                    FROM tour_images ti
                    WHERE ti.tour_id = t.tour_id AND ti.show='1'
                    LIMIT 1) AS image_url
                FROM {$this->table} t
                WHERE t.tour_id=:id AND t.is_deleted=0
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id'=>$tour_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getImages($tour_id) {
        $sql = "SELECT image_url FROM tour_images WHERE tour_id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id'=>$tour_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSchedules($tour_id) {
        $sql = "SELECT day_number, content FROM tour_schedules WHERE tour_id=:id ORDER BY day_number ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id'=>$tour_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT tour_id, name, description, price, departure, departure_date, end_date, quantity, status, is_deleted, created_at, updated_at
                FROM {$this->table}
                WHERE tour_id = :id AND is_deleted = 0";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO {$this->table} 
                (name, description, price, departure, departure_date, end_date, quantity, status, created_at, updated_at)
                VALUES (:name, :description, :price, :departure, :departure_date, :end_date, :quantity, :status, NOW(), NOW())";
        $stmt = $this->conn->prepare($sql);

        $data = [
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => floatval($data['price']),
            'departure' => $data['departure'],
            'departure_date' => $data['departure_date'],
            'end_date' => $data['end_date'],
            'quantity' => intval($data['quantity']),
            'status' => $data['status']
        ];

        return $stmt->execute($data);
    }

    public function update($id, $data) {
        $sql = "UPDATE {$this->table} SET 
                    name=:name, description=:description, price=:price, 
                    departure=:departure, departure_date=:departure_date, end_date=:end_date, quantity=:quantity, status=:status, 
                    updated_at=NOW()
                WHERE tour_id=:id";
        $stmt = $this->conn->prepare($sql);

        $data = [
            'id' => $id,
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => floatval($data['price']),
            'departure' => $data['departure'],
            'departure_date' => $data['departure_date'],
            'end_date' => $data['end_date'],
            'quantity' => intval($data['quantity']),
            'status' => $data['status']
        ];

        return $stmt->execute($data);
    }

    public function delete($id) {
        $sql = "UPDATE {$this->table} SET is_deleted=1, updated_at=NOW() WHERE tour_id=:id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public static function calculateDays($departure_date, $end_date) {
        $start = new DateTime($departure_date);
        $end = new DateTime($end_date);
        return $start->diff($end)->days + 1;
    }
}
