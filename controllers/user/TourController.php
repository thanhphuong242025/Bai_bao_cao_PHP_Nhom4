<?php
require_once __DIR__ . '/../../models/Tour.php';
require_once __DIR__ . '/../../models/Review.php';
require_once __DIR__ . '/../../models/Destination.php';
require_once __DIR__ . '/../../models/TourCategory.php';

class TourController {
    private $tourModel;
    private $reviewModel;
    private $destinationModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->tourModel = new Tour();
        $this->reviewModel = new Review();
        $this->destinationModel = new Destination();
    }

    public function index() {
        $filters = [
            'destination' => $_GET['destination'] ?? '',
            'price_range' => $_GET['price_range'] ?? '',   
            'rating'      => $_GET['rating'] ?? '',       
            'category'    => $_GET['category'] ?? '',     
            'sort'        => $_GET['sort'] ?? ''
        ];

        $tours = $this->tourModel->searchTours($filters);

        $destinations = $this->destinationModel->getAll();

        require_once __DIR__ . '/../../models/TourCategory.php';
        $categoryModel = new TourCategory();
        $categories = $categoryModel->getAll();

        $pageTitle = "Danh sách tour";

        $view = __DIR__ . '/../../views/user/tours/index.php';
        ob_start();
        include $view;
        $content = ob_get_clean();

        include __DIR__ . '/../../views/user/layouts/layout_user.php';
    }




    public function detail($tour_id) {
        $user_id = $_SESSION['user']['user_id'] ?? null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user_id) {
            $rating = (int)($_POST['rating'] ?? 0);
            $comment = trim($_POST['comment'] ?? '');

            if ($rating >= 1 && $rating <= 5 && $comment !== '') {
                $existingReview = $this->reviewModel->getByTourAndUser($tour_id, $user_id);
                if (!$existingReview) {
                    $this->reviewModel->add($tour_id, $user_id, $rating, $comment);
                }
                header("Location: /tour/$tour_id");
                exit;
            }
        }

        $tour = $this->tourModel->getByIdWithRelations($tour_id);
        if (!$tour) {
            http_response_code(404);
            echo "Tour không tồn tại";
            exit;
        }

        if (!empty($tour['departure_date']) && !empty($tour['end_date'])) {
            $days = $this->tourModel::calculateDays($tour['departure_date'], $tour['end_date']);
            $tour['duration_display'] = $days . 'N' . ($days-1) . 'D';
        } else {
            $tour['duration_display'] = 'Chưa xác định';
        }

        $images = $this->tourModel->getImages($tour_id) ?? [];
        $mainImage = null;
        $subImages = [];

        foreach ($images as $img) {
            if (($img['show'] ?? 0) == 1) $mainImage = $img;
            else $subImages[] = $img;
        }

        $schedules = $this->tourModel->getSchedules($tour_id) ?? [];

        $reviews = $this->reviewModel->getByTour($tour_id, 10) ?? [];
        $avg_rating = $this->reviewModel->getAvgRating($tour_id) ?? 0;

        $userReview = null;
        if ($user_id) {
            $userReview = $this->reviewModel->getByTourAndUser($tour_id, $user_id);
        }

        $pageTitle = $tour['name'];

        ob_start();
        include __DIR__ . '/../../views/user/tours/detail.php';
        $content = ob_get_clean();

        include __DIR__ . '/../../views/user/layouts/layout_user.php';
    }

    public function byDestination($destinationId) {
        require_once __DIR__ . '/../../models/Tour.php';
        $tourModel = new Tour();
        $tours = $tourModel->getByDestination($destinationId);

        $pageTitle = "Tour theo điểm đến";

        $viewFile = __DIR__ . '/../../views/user/tours/index.php';

        ob_start();
        include $viewFile;
        $content = ob_get_clean();

        include __DIR__ . '/../../views/user/layouts/layout_user.php';
    }

    public function search() {
        $filters = [
            'destination' => $_GET['destination'] ?? '',
            'departure_date' => $_GET['departure_date'] ?? '',
            'price_range' => $_GET['price_range'] ?? '',
            'sort' => $_GET['sort'] ?? ''
        ];

        $tours = $this->tourModel->searchTours($filters);
        $destinations = $this->destinationModel->getAll();

        $pageTitle = "Kết quả tìm kiếm";
        $view = __DIR__ . '/../../views/user/tours/search.php';
        ob_start();
        include $view;
        $content = ob_get_clean();
        include __DIR__ . '/../../views/user/layouts/layout_user.php';
    }

}


