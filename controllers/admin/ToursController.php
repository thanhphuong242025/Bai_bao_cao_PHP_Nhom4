<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../helpers/functions.php';
require_once __DIR__ . '/../../models/Tour.php';
require_once __DIR__ . '/../../models/TourImage.php';
require_once __DIR__ . '/../../models/TourSchedule.php';
require_once __DIR__ . '/../../models/Destination.php';
require_once __DIR__ . '/../../models/TourCategory.php';
require_once __DIR__ . '/../../models/TourMap.php';

class ToursController {
    private $tourModel;
    private $imageModel;
    private $scheduleModel;
    private $destinationModel;
    private $categoryModel;
    private $mapModel;
    private $uploadDir;

    public function __construct() {
        if (!isAdminLoggedIn()) redirect('/admin');

        $this->tourModel        = new Tour();
        $this->imageModel       = new TourImage();
        $this->scheduleModel    = new TourSchedule();
        $this->destinationModel = new Destination();
        $this->categoryModel    = new TourCategory();
        $this->mapModel         = new TourMap();
        $this->uploadDir        = __DIR__ . '/../../public/assets/uploads/tours/';

        if (!is_dir($this->uploadDir)) mkdir($this->uploadDir, 0777, true);
    }

    public function index() {
        $tours = $this->tourModel->getAllWithRelations();
        $this->render('index', ['tours' => $tours, 'pageTitle' => "Quản lý tour"]);
    }

    public function view($tourId) {
        $tour = $this->tourModel->getById($tourId);
        if (!$tour) { 
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'text' => 'Tour không tồn tại!'
            ];
            redirect('/admin/tours');
        }

        $tour['duration_days'] = Tour::calculateDays($tour['departure_date'], $tour['end_date']);

        $data = [
            'tour' => $tour,
            'destinations' => $this->mapModel->getDestinations($tourId),
            'categories'   => $this->mapModel->getCategories($tourId),
            'schedules'    => $this->scheduleModel->getByTour($tourId),
            'images'       => $this->imageModel->getByTour($tourId),
            'pageTitle'    => "Chi tiết tour"
        ];
        $this->render('view', $data);
    }

    public function add() {
        $destinations = $this->destinationModel->getAll();
        $categories   = $this->categoryModel->getAll();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->collectTourData($_POST);
            $errors = $this->validateTourData($data);

            if (!$errors) {
                try {
                    $this->tourModel->create($data);
                    $tourId = $this->tourModel->getLastInsertId();

                    $this->saveRelations($tourId, $_POST, $destinations, $categories);
                    $this->saveSchedules($tourId, $_POST['schedules'] ?? []);
                    $this->uploadImages($tourId, $_FILES);

                    $_SESSION['flash_message'] = [
                        'type' => 'success',
                        'text' => 'Thêm tour mới thành công!'
                    ];
                    redirect('/admin/tours');

                } catch (PDOException $e) {
                    $_SESSION['flash_message'] = [
                        'type' => 'error',
                        'text' => 'Lỗi khi thêm tour: ' . $e->getMessage()
                    ];
                    redirect('/admin/tours/add');
                }
            } else {
                $_SESSION['flash_message'] = [
                    'type' => 'error',
                    'text' => '<ul><li>' . implode('</li><li>', $errors) . '</li></ul>'
                ];
            }
        }

        $this->render('add', [
            'destinations' => $destinations,
            'categories'   => $categories,
            'errors'       => $errors,
            'pageTitle'    => "Thêm tour mới"
        ]);
    }

    public function edit($tourId) {
        $tour = $this->tourModel->getById($tourId);
        if (!$tour) { 
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'text' => 'Tour không tồn tại!'
            ];
            redirect('/admin/tours');
        }

        $destinations  = $this->destinationModel->getAll();
        $categories    = $this->categoryModel->getAll();
        $selectedDest  = $this->mapModel->getDestinations($tourId);
        $selectedCate  = $this->mapModel->getCategories($tourId);
        $schedules     = $this->scheduleModel->getByTour($tourId);
        $images        = $this->imageModel->getByTour($tourId);
        $errors        = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->collectTourData($_POST);
            $errors = $this->validateTourData($data);

            if (!$errors) {
                try {
                    $this->tourModel->update($tourId, $data);
                    $this->saveRelations($tourId, $_POST, $destinations, $categories);
                    $this->scheduleModel->deleteByTour($tourId);
                    $this->saveSchedules($tourId, $_POST['schedules'] ?? []);
                    $this->uploadImages($tourId, $_FILES, true);

                    $_SESSION['flash_message'] = [
                        'type' => 'success',
                        'text' => 'Cập nhật tour thành công!'
                    ];
                    redirect('/admin/tours');

                } catch (PDOException $e) {
                    $_SESSION['flash_message'] = [
                        'type' => 'error',
                        'text' => 'Lỗi khi cập nhật tour: ' . $e->getMessage()
                    ];
                }
            } else {
                $_SESSION['flash_message'] = [
                    'type' => 'error',
                    'text' => '<ul><li>' . implode('</li><li>', $errors) . '</li></ul>'
                ];
            }
        }

        $this->render('edit', [
            'tour'         => $tour,
            'destinations' => $destinations,
            'categories'   => $categories,
            'selectedDest' => $selectedDest,
            'selectedCate' => $selectedCate,
            'schedules'    => $schedules,
            'images'       => $images,
            'errors'       => $errors,
            'pageTitle'    => "Sửa tour"
        ]);
    }

    public function delete($tourId) {
        try {
            $allImages = $this->imageModel->getByTour($tourId);
            foreach ($allImages as $img) {
                $file = $this->uploadDir . $img['filename'];
                if (file_exists($file)) unlink($file);
            }

            $this->tourModel->delete($tourId);

            $_SESSION['flash_message'] = [
                'type' => 'success',
                'text' => 'Tour đã được xóa thành công!'
            ];

        } catch (PDOException $e) {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'text' => 'Lỗi khi xóa tour!'
            ];
        }

        redirect('/admin/tours');
    }

    private function render($view, $data = []) {
        extract($data);
        $viewFile = __DIR__ . "/../../views/admin/tours/$view.php";
        ob_start();
        include $viewFile;
        $content = ob_get_clean();
        include __DIR__ . '/../../views/admin/layouts/layout_admin.php';
    }

    private function collectTourData($post) {
        return [
            'name'           => trim($post['name'] ?? ''),
            'description'    => $post['description'] ?? '',
            'price'          => $post['price'] ?? 0,
            'departure'      => trim($post['departure'] ?? ''),
            'departure_date' => $post['departure_date'] ?? '',
            'end_date'       => $post['end_date'] ?? '',
            'status'         => $post['status'] ?? 'active',
            'quantity'       => $post['quantity'] ?? 0
        ];
    }

    private function validateTourData($data) {
        $errors = [];
        if (empty($data['name'])) $errors[] = "Tên tour không được để trống";
        if (empty($data['departure'])) $errors[] = "Nơi khởi hành không được để trống";
        if ($data['price'] <= 0) $errors[] = "Giá tour phải lớn hơn 0";
        if (empty($data['departure_date']) || empty($data['end_date'])) $errors[] = "Ngày khởi hành và kết thúc không được để trống";
        return $errors;
    }

    private function saveRelations($tourId, $post, $destinations, $categories) {
        $destinationIds = $post['destinations'] ?? [];
        if (is_string($destinationIds)) $destinationIds = array_filter(explode(',', $destinationIds));
        $destinationIds = array_filter($destinationIds, fn($id) => in_array($id, array_column($destinations, 'destination_id')));
        $this->mapModel->saveDestinations($tourId, $destinationIds);

        $categoryIds = $post['categories'] ?? [];
        if (is_string($categoryIds)) $categoryIds = array_filter(explode(',', $categoryIds));
        $categoryIds = array_filter($categoryIds, fn($id) => in_array($id, array_column($categories, 'category_id')));
        $this->mapModel->saveCategories($tourId, $categoryIds);
    }

    private function saveSchedules($tourId, $schedules) {
        foreach ($schedules as $day => $data) {
            $title = trim($data['title'] ?? '');
            $content = trim($data['content'] ?? '');
            if ($title !== '' || $content !== '') {
                $this->scheduleModel->add($tourId, $day, $title, $content);
            }
        }
    }

    private function uploadImages($tourId, $files, $deleteOld = false) {
        $hasNewImages = (!empty($files['main_image']['name']) || !empty($files['sub_images']['name'][0]));

        if ($deleteOld && $hasNewImages) {
            $allImages = $this->imageModel->getByTour($tourId);
            foreach ($allImages as $img) {
                $file = $this->uploadDir . $img['filename'];
                if (file_exists($file)) unlink($file);
                $this->imageModel->delete($img['image_id']);
            }
        }

        if (!empty($files['main_image']['name'])) {
            $tmp = $files['main_image']['tmp_name'];
            $filename = time() . "_" . basename($files['main_image']['name']);
            if (move_uploaded_file($tmp, $this->uploadDir . $filename)) {
                $this->imageModel->add($tourId, $filename, 1);
            }
        }

        if (!empty($files['sub_images']['name'][0])) {
            foreach ($files['sub_images']['tmp_name'] as $key => $tmp) {
                if ($files['sub_images']['error'][$key] === 0) {
                    $filename = time() . "_" . basename($files['sub_images']['name'][$key]);
                    if (move_uploaded_file($tmp, $this->uploadDir . $filename)) {
                        $this->imageModel->add($tourId, $filename, 0);
                    }
                }
            }
        }
    }
}
