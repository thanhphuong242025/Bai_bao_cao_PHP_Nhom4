<?php
require_once __DIR__ . '/../../models/Tour.php';
require_once __DIR__ . '/../../models/Destination.php';

class HomeController {
    private $tourModel;
    private $destinationModel;

    public function __construct() {
        $this->tourModel = new Tour();
        $this->destinationModel = new Destination();
    }

    public function index() {
        $filters = [
            'destination' => $_GET['destination'] ?? '',
            'departure_date' => $_GET['departure_date'] ?? '',
            'price_range' => $_GET['price_range'] ?? ''
        ];
        $sort = $_GET['sort'] ?? '';

        if(!empty($filters['destination']) || !empty($filters['departure_date']) || !empty($filters['price_range']) || !empty($sort)){
            $tours = $this->tourModel->searchTours($filters, $sort);
        } else {
            $tours = $this->tourModel->getLatestTours(8);
        }

        $topBookedTours = $this->tourModel->getTopBooked(8);

        $destinations = $this->destinationModel->getPopular(9);

        $fiveStarReviews = $this->tourModel->getFiveStarReviews(3);

        $pageTitle = "Trang chủ";
        $view = __DIR__ . '/../../views/user/home/index.php';
        ob_start();
        include $view;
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
        $view = __DIR__ . '/../../views/user/home/search.php';
        ob_start();
        include $view;
        $content = ob_get_clean();
        include __DIR__ . '/../../views/user/layouts/layout_user.php';
    }

}
