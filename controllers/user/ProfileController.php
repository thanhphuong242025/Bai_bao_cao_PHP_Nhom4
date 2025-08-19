<?php
require_once __DIR__ . '/../../models/User.php';

class ProfileController {
    private $userModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->userModel = new User();
    }

    public function handleRequest() {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login');
        }

        $action = $_POST['action'] ?? '';
        switch ($_SERVER['REQUEST_METHOD']) {
            case 'POST':
                $this->handlePost($action);
                break;
            default:
                $this->view();
        }
    }

    private function handlePost($action) {
        switch ($action) {
            case 'update_info':
                $this->updateInfo();
                break;
            case 'change_password':
                $this->changePassword();
                break;
            case 'upload_avatar':
                $this->uploadAvatar();
                break;
            case 'delete_avatar': 
                $this->deleteAvatar();
                break;
            default:
                $this->view();
        }
    }

    private function view($errorsUpdate = [], $successUpdate = false, $errorsPass = [], $successPass = false, $errorsAvatar = [], $successAvatar = false) {
        $userId = $_SESSION['user']['user_id'];
        $user = $this->userModel->getById($userId) ?: [];

        $content = $this->renderView($user, $errorsUpdate, $successUpdate, $errorsPass, $successPass, $errorsAvatar, $successAvatar);
        require __DIR__ . '/../../views/user/layouts/layout_user.php';
    }

    private function updateInfo() {
        $userId = $_SESSION['user']['user_id'];

        $full_name = trim($_POST['full_name'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $phone     = trim($_POST['phone'] ?? '');
        $address   = trim($_POST['address'] ?? '');

        $errors = [];

        if ($full_name === '') $errors[] = "Họ tên không được để trống.";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email không hợp lệ.";
        if ($phone && !preg_match('/^\+?\d{7,15}$/', $phone)) $errors[] = "Số điện thoại không hợp lệ.";

        if (empty($errors)) {
            if ($this->userModel->updateInfo($userId, $full_name, $email, $phone, $address)) {
                $_SESSION['user'] = array_merge($_SESSION['user'], [
                    'full_name' => $full_name,
                    'email'     => $email,
                    'phone'     => $phone,
                    'address'   => $address
                ]);
                $this->view([], true);
                return;
            }
            $errors[] = "Cập nhật thất bại, vui lòng thử lại.";
        }

        $this->view($errors);
    }

    private function changePassword() {
        $userId = $_SESSION['user']['user_id'];

        $old = $_POST['old_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $errors = [];

        if (!$old || !$new || !$confirm) {
            $errors[] = "Vui lòng điền đầy đủ các trường.";
        } else {
            $user = $this->userModel->getByIdWithPassword($userId);
            if (!$user || !password_verify($old, $user['password'])) {
                $errors[] = "Mật khẩu cũ không đúng.";
            }
            if (strlen($new) < 6) {
                $errors[] = "Mật khẩu mới phải ít nhất 6 ký tự.";
            }
            if ($new !== $confirm) {
                $errors[] = "Mật khẩu mới và xác nhận mật khẩu không khớp.";
            }
        }

        if (empty($errors)) {
            if ($this->userModel->updatePassword($userId, password_hash($new, PASSWORD_DEFAULT))) {
                $this->view([], false, [], true);
                return;
            }
            $errors[] = "Đổi mật khẩu thất bại, vui lòng thử lại.";
        }

        $this->view([], false, $errors);
    }

    private function uploadAvatar() {
        $userId = $_SESSION['user']['user_id'];
        $errors = [];

        if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Vui lòng chọn file hợp lệ.";
        } else {
            $file = $_FILES['avatar'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($ext, $allowed)) {
                $errors[] = "Chỉ cho phép file: jpg, jpeg, png, gif.";
            } elseif ($file['size'] > 2 * 1024 * 1024) {
                $errors[] = "Kích thước file tối đa 2MB.";
            } else {
                $uploadDir = __DIR__ . '/../../public/assets/uploads/avatars/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                $fileName = 'avatar_' . $userId . '_' . time() . '.' . $ext;
                $dest = $uploadDir . $fileName;

                $oldAvatar = $this->userModel->getById($userId)['avatar'] ?? '';
                if ($oldAvatar && file_exists($uploadDir . $oldAvatar)) {
                    @unlink($uploadDir . $oldAvatar);
                }

                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    $this->userModel->updateAvatar($userId, $fileName);
                    $_SESSION['user']['avatar'] = $fileName;
                    $this->view([], false, [], false, [], true);
                    return;
                } else {
                    $errors[] = "Upload thất bại, vui lòng thử lại.";
                }
            }
        }

        $this->view([], false, [], false, $errors);
    }
        private function deleteAvatar() {
        $userId = $_SESSION['user']['user_id'];
        $errors = [];

        $user = $this->userModel->getById($userId);
        $avatar = $user['avatar'] ?? '';

        $uploadDir = __DIR__ . '/../../public/assets/uploads/avatars/';

        if ($avatar && $avatar !== 'avt_macdinh.jpg') {
            $avatarPath = $uploadDir . $avatar;
            if (file_exists($avatarPath)) {
                @unlink($avatarPath);
            }

            $this->userModel->updateAvatar($userId, null);

            $_SESSION['user']['avatar'] = '';

            $this->view([], false, [], false, [], false); 
            return;
        }

        $errors[] = "Không có avatar để xóa.";
        $this->view([], false, [], false, $errors);
    }


    private function renderView($user, $errorsUpdate, $successUpdate, $errorsPass, $successPass, $errorsAvatar, $successAvatar) {
        ob_start();
        include __DIR__ . '/../../views/user/profile/view.php';
        return ob_get_clean();
    }

    private function isLoggedIn() {
        return isset($_SESSION['user']);
    }

    private function redirect($url) {
        header("Location: $url");
        exit;
    }
    public function lstour() {
        if(!isset($_SESSION['user'])) {
            header("Location: /login");
            exit;
        }

        $userId = $_SESSION['user']['user_id'];
        require_once __DIR__ . '/../../models/Booking.php';
        $bookingModel = new Booking();
        $bookings = $bookingModel->getByUser($userId);

    
        $content = $this->renderLstourView($bookings);

        
        require __DIR__ . '/../../views/user/layouts/layout_user.php';
    }


    private function renderLstourView($bookings) {
        ob_start();
        include __DIR__ . '/../../views/user/profile/lstour.php';
        return ob_get_clean();
    }
    
}


