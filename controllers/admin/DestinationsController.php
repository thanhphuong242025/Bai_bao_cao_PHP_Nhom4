<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../helpers/functions.php';
require_once __DIR__ . '/../../models/Destination.php';

class DestinationsController {
    private $destinationModel;

    public function __construct() {
        if (!isAdminLoggedIn()) {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'text' => 'Bạn không có quyền truy cập!'
            ];
            redirect('/admin');
        }
        $this->destinationModel = new Destination();
    }

    public function index() {
        $destinations = $this->destinationModel->getAll();

        $pageTitle = "Quản lý địa điểm";
        $view = __DIR__ . '/../../views/admin/destinations/index.php';
        ob_start();
        include $view;
        $content = ob_get_clean();

        include __DIR__ . '/../../views/admin/layouts/layout_admin.php';
    }

    public function add() {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $image = null;

            if (empty($name)) $errors[] = "Tên địa điểm không được để trống";
            if ($this->destinationModel->exists($name)) $errors[] = "Địa điểm này đã tồn tại";

            if (!empty($_FILES['image']['name'])) {
                $targetDir = __DIR__ . '/../../public/assets/uploads/destinations/';
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $targetDir . $fileName;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $image = $fileName; 
                } else {
                    $errors[] = "Upload ảnh thất bại!";
                }
            }

            if (empty($errors)) {
                $this->destinationModel->create([
                    'name' => $name,
                    'image' => $image
                ]);

                $_SESSION['flash_message'] = [
                    'type' => 'success',
                    'text' => 'Thêm địa điểm thành công!'
                ];
                redirect('/admin/destinations');
            } else {
                $_SESSION['flash_message'] = [
                    'type' => 'error',
                    'text' => implode('<br>', $errors)
                ];
            }
        }

        $pageTitle = "Thêm địa điểm";
        $view = __DIR__ . '/../../views/admin/destinations/add.php';
        ob_start();
        include $view;
        $content = ob_get_clean();

        include __DIR__ . '/../../views/admin/layouts/layout_admin.php';
    }

    public function edit($destinationId) {
        $destination = $this->destinationModel->getById($destinationId);
        if (!$destination) {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'text' => 'Địa điểm không tồn tại!'
            ];
            redirect('/admin/destinations');
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $image = $destination['image']; // giữ ảnh cũ mặc định

            if (empty($name)) $errors[] = "Tên địa điểm không được để trống";

            // Upload ảnh mới nếu có
            if (!empty($_FILES['image']['name'])) {
                $targetDir = __DIR__ . '/../../public/assets/uploads/destinations/';
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $targetDir . $fileName;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $image = $fileName;
                } else {
                    $errors[] = "Upload ảnh thất bại!";
                }
            }

            if (empty($errors)) {
                $this->destinationModel->update($destinationId, [
                    'name' => $name,
                    'image' => $image
                ]);

                $_SESSION['flash_message'] = [
                    'type' => 'success',
                    'text' => 'Cập nhật địa điểm thành công!'
                ];
                redirect('/admin/destinations');
            } else {
                $_SESSION['flash_message'] = [
                    'type' => 'error',
                    'text' => implode('<br>', $errors)
                ];
            }
        }

        $pageTitle = "Sửa địa điểm";
        $view = __DIR__ . '/../../views/admin/destinations/edit.php';
        ob_start();
        include $view;
        $content = ob_get_clean();

        include __DIR__ . '/../../views/admin/layouts/layout_admin.php';
    }

    public function delete($destinationId) {
        try {
            $this->destinationModel->delete($destinationId); 

            $_SESSION['flash_message'] = [
                'type' => 'success',
                'text' => 'Địa điểm đã bị xóa mềm!'
            ];
        } catch (PDOException $e) {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'text' => 'Lỗi khi xóa địa điểm!'
            ];
        }

        redirect('/admin/destinations');
    }

   
}
?>
