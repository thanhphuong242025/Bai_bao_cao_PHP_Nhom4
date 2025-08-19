<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__.'/../../helpers/functions.php';
require_once __DIR__.'/../../models/Booking.php';
require_once __DIR__.'/../../models/BookingDetails.php';

class BookingsController {
    private $bookingModel;
    private $detailModel;

    public function __construct() {
        if (!isAdminLoggedIn()) redirect('/admin');

        $this->bookingModel = new Booking();
        $this->detailModel  = new BookingDetails();
    }

    public function index() {
        $bookings = $this->bookingModel->getAll();
        $pageTitle = "Quản lý đặt tour";
        $view = __DIR__.'/../../views/admin/bookings/index.php';
        ob_start();
        include $view;
        $content = ob_get_clean();
        include __DIR__.'/../../views/admin/layouts/layout_admin.php';
    }

    public function view($id) {
        $booking = $this->bookingModel->getById($id);
        if (!$booking) { echo "Booking không tồn tại"; exit; }
        $details = $this->detailModel->getByBooking($id);

        $pageTitle = "Chi tiết đặt tour #".$id;
        $view = __DIR__.'/../../views/admin/bookings/view.php';
        ob_start();
        include $view;
        $content = ob_get_clean();
        include __DIR__.'/../../views/admin/layouts/layout_admin.php';
    }

    public function edit($id) {
        $booking = $this->bookingModel->getById($id);
        if (!$booking) { echo "Booking không tồn tại"; exit; }

        $stmt = $this->bookingModel->conn->prepare("SELECT * FROM payments WHERE booking_id=:bid LIMIT 1");
        $stmt->execute(['bid'=>$id]);
        $payment = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$payment) { echo "Không tìm thấy thanh toán cho booking này"; exit; }

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $status          = $_POST['status'] ?? 'pending';
            $payment_status  = $_POST['payment_status'] ?? 'unpaid';
            $note            = $_POST['note'] ?? '';
            $payment_method  = $_POST['payment_method'] ?? $payment['payment_method'];

            $this->bookingModel->update($id, $status, $payment_status, $note);

            $stmt = $this->bookingModel->conn->prepare("
                UPDATE payments 
                SET payment_method=:pm, status=:ps
                WHERE booking_id=:bid
            ");
            $stmt->execute([
                'pm'  => $payment_method,
                'ps'  => $payment_status,
                'bid' => $id
            ]);

            $_SESSION['flash_message'] = [
                'type' => 'success',
                'msg'  => 'Cập nhật booking thành công!'
            ];

            redirect('/admin/bookings');
        }

        $pageTitle = "Sửa đặt tour #".$id;
        $view = __DIR__.'/../../views/admin/bookings/edit.php';
        ob_start();
        include $view;
        $content = ob_get_clean();
        include __DIR__.'/../../views/admin/layouts/layout_admin.php';
    }

    public function delete($id) {
        $this->bookingModel->softDelete($id);

        $_SESSION['flash_message'] = [
            'type' => 'success',
            'msg'  => 'Xóa booking thành công!'
        ];

        redirect('/admin/bookings');
    }
}
