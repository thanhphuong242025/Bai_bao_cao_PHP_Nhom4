<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../helpers/functions.php';
require_once __DIR__ . '/../../models/TourCategory.php';

class TourCategoriesController {
    private $categoryModel;

    public function __construct() {
        if (!isAdminLoggedIn()) {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'text' => 'Bạn không có quyền truy cập!'
            ];
            redirect('/admin');
        }
        $this->categoryModel = new TourCategory();
    }

    public function index() {
        $categories = $this->categoryModel->getAll();

        $pageTitle = "Quản lý danh mục tour";
        $view = __DIR__ . '/../../views/admin/tour_categories/index.php';
        ob_start();
        include $view;
        $content = ob_get_clean();

        include __DIR__ . '/../../views/admin/layouts/layout_admin.php';
    }

    public function add() {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');

            if (empty($name)) $errors[] = "Tên danh mục không được để trống";
            if ($this->categoryModel->exists($name)) $errors[] = "Danh mục này đã tồn tại";

            if (!$errors) {
                $this->categoryModel->create(['name' => $name]);
                $_SESSION['flash_message'] = [
                    'type' => 'success',
                    'text' => 'Thêm danh mục thành công!'
                ];
                redirect('/admin/tour_categories');
            } else {
                $_SESSION['flash_message'] = [
                    'type' => 'error',
                    'text' => implode('<br>', $errors)
                ];
            }
        }

        $pageTitle = "Thêm danh mục tour";
        $view = __DIR__ . '/../../views/admin/tour_categories/add.php';
        ob_start();
        include $view;
        $content = ob_get_clean();

        include __DIR__ . '/../../views/admin/layouts/layout_admin.php';
    }

    public function edit($categoryId) {
        $category = $this->categoryModel->getById($categoryId);
        if (!$category) {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'text' => 'Danh mục không tồn tại!'
            ];
            redirect('/admin/tour_categories');
        }

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');

            if (empty($name)) $errors[] = "Tên danh mục không được để trống";

            if (!$errors) {
                $this->categoryModel->update($categoryId, ['name' => $name]);
                $_SESSION['flash_message'] = [
                    'type' => 'success',
                    'text' => 'Cập nhật danh mục thành công!'
                ];
                redirect('/admin/tour_categories');
            } else {
                $_SESSION['flash_message'] = [
                    'type' => 'error',
                    'text' => implode('<br>', $errors)
                ];
            }
        }

        $pageTitle = "Sửa danh mục tour";
        $view = __DIR__ . '/../../views/admin/tour_categories/edit.php';
        ob_start();
        include $view;
        $content = ob_get_clean();

        include __DIR__ . '/../../views/admin/layouts/layout_admin.php';
    }

    public function delete($categoryId) {
        $this->categoryModel->delete($categoryId);
        $_SESSION['flash_message'] = [
            'type' => 'success',
            'text' => 'Danh mục đã bị xóa!'
        ];
        redirect('/admin/tour_categories');
    }
}
?>
