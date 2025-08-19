<?php
require_once __DIR__ . '/Booking.php';

class BookingDetails {
    public $conn;

    public function __construct() {
        $booking = new Booking();
        $this->conn = $booking->conn;
    }

    public function getByBooking($bookingId) {
        $sql = "SELECT bd.*, t.name AS tour_name 
                FROM booking_details bd
                JOIN tours t ON bd.tour_id = t.tour_id
                WHERE bd.booking_id = :booking_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['booking_id' => $bookingId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($booking_id, $tour_id, $quantity, $price) {
        $sql = "INSERT INTO booking_details (booking_id, tour_id, quantity, price)
                VALUES (:booking_id, :tour_id, :quantity, :price)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'booking_id' => $booking_id,
            'tour_id'    => $tour_id,
            'quantity'   => $quantity,
            'price'      => $price
        ]);
    }

    public function deleteByBooking($bookingId) {
        $sql = "DELETE FROM booking_details WHERE booking_id = :booking_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['booking_id' => $bookingId]);
    }
}
