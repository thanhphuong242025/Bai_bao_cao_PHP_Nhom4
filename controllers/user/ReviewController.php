<?php
require_once __DIR__ . '/../../models/Review.php';

class ReviewController {
    private $reviewModel;

    public function __construct() {
        if(session_status() === PHP_SESSION_NONE) session_start();
        $this->reviewModel = new Review();
    }

    public function add() {
        if(!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        $tour_id = $_POST['tour_id'] ?? null;
        $rating  = $_POST['rating'] ?? null;
        $comment = trim($_POST['comment'] ?? '');
        $user_id = $_SESSION['user']['user_id'];
        $errors  = [];

        if(!$tour_id || !$rating || !$comment) {
            $errors[] = "Vui lòng điền đầy đủ thông tin.";
        }

        if(empty($errors)) {
            $existing = $this->reviewModel->getByTourAndUser($tour_id, $user_id);
            if($existing) {
                $errors[] = "Bạn đã đánh giá tour này. Không thể chỉnh sửa hoặc xóa.";
            } else {
                $success = $this->reviewModel->add($tour_id, $user_id, (int)$rating, $comment);
                if($success) {
                    header("Location: /tours/view/$tour_id");
                    exit;
                } else {
                    $errors[] = "Đã xảy ra lỗi, vui lòng thử lại.";
                }
            }
        }

        $_SESSION['review_errors'] = $errors;
        header("Location: /tours/view/$tour_id");
        exit;
    }
}
