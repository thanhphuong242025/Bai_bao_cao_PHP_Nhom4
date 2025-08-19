<?php
require_once __DIR__ . '/../../models/Tour.php';
require_once __DIR__ . '/../../models/Booking.php';
require_once __DIR__ . '/../../models/BookingDetails.php';

class BookingController {
    private $tourModel;
    private $bookingModel;
    private $detailModel;

    public function __construct() {
        $this->tourModel = new Tour();
        $this->bookingModel = new Booking();
        $this->detailModel = new BookingDetails();

        if(session_status() === PHP_SESSION_NONE) session_start();
    }


    public function showForm($tour_id) {
        $tour = $this->tourModel->getById($tour_id);
        if(!$tour) {
            header('Location: /tours');
            exit;
        }

        $user = $_SESSION['user'] ?? null;

        if ($user) {
            $stmt = $this->bookingModel->conn->prepare("
                SELECT full_name, email, phone, address 
                FROM users 
                WHERE user_id = :uid
            ");
            $stmt->execute(['uid' => $user['user_id']]);
            $user_data = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user_data) {
                $user = array_merge($user, $user_data); 
                $_SESSION['user']['full_name'] = $user['full_name'];
                $_SESSION['user']['email']     = $user['email'];
                $_SESSION['user']['phone']     = $user['phone'];
                $_SESSION['user']['address']   = $user['address'];
            }
        } else {
            $user = [];
        }

        $layout_title = "Đặt Tour";
        ob_start();
        require __DIR__ . '/../../views/user/booking/index.php';
        $content = ob_get_clean();
        require __DIR__ . '/../../views/user/layouts/layout_user.php';
    }


    public function submitBooking($tour_id) {
        if(!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        $tour = $this->tourModel->getById($tour_id);
        if(!$tour) {
            header('Location: /tours');
            exit;
        }

        $full_name = trim($_POST['full_name'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $phone     = trim($_POST['phone'] ?? '');
        $address   = trim($_POST['address'] ?? '');
        $quantity  = max(1, intval($_POST['quantity'] ?? 1));
        $payment_method = $_POST['payment_method'] ?? 'cash';
        $total_amount = $quantity * $tour['price'];

        try {
           
            $stmt = $this->tourModel->conn->prepare("
                UPDATE tours 
                SET quantity = quantity - :qty 
                WHERE tour_id = :tour_id AND quantity >= :qty
            ");
            $stmt->execute([
                'qty' => $quantity,
                'tour_id' => $tour_id
            ]);
            if($stmt->rowCount() == 0){
                throw new Exception("Số lượng tour còn lại không đủ");
            }

          
            $booking_id = $this->bookingModel->create($_SESSION['user']['user_id'], $total_amount);

        
            $this->detailModel->create($booking_id, $tour_id, $quantity, $tour['price']);

           
            $stmt = $this->bookingModel->conn->prepare("
                UPDATE users 
                SET full_name=:full_name, email=:email, phone=:phone, address=:address
                WHERE user_id=:user_id
            ");
            $stmt->execute([
                'full_name' => $full_name,
                'email'     => $email,
                'phone'     => $phone,
                'address'   => $address,
                'user_id'   => $_SESSION['user']['user_id']
            ]);

           
            $_SESSION['user']['full_name'] = $full_name;
            $_SESSION['user']['email']     = $email;
            $_SESSION['user']['phone']     = $phone;
            $_SESSION['user']['address']   = $address;

           
            $stmt = $this->bookingModel->conn->prepare("
                INSERT INTO payments (booking_id, amount, payment_method, status)
                VALUES (:booking_id, :amount, :payment_method, 'pending')
            ");
            $stmt->execute([
                'booking_id'     => $booking_id,
                'amount'         => $total_amount,
                'payment_method' => $payment_method
            ]);

          
            header("Location: /tour/$tour_id/booking-success?bid=$booking_id");
            exit;

        } catch (Exception $e) {
            die("Đặt tour thất bại: " . $e->getMessage());
        }
    }


    public function success($booking_id) {
        $booking = $this->bookingModel->getById($booking_id);
        $details = $this->detailModel->getByBooking($booking_id);

        $layout_title = "Booking thành công";
        ob_start();
        require __DIR__ . '/../../views/user/booking/success.php';
        $content = ob_get_clean();
        require __DIR__ . '/../../views/user/layouts/layout_user.php';
    }
}
