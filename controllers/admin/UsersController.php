<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../helpers/functions.php';
require_once __DIR__ . '/../../models/User.php';

class UsersController {
    private $userModel;

    public function __construct() {
        if (!isAdminLoggedIn()) {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'text' => 'Bạn không có quyền truy cập!'
            ];
            redirect('/admin');
        }
        $this->userModel = new User();
    }

    public function index() {
        $sql = "SELECT user_id, username, full_name, email, role_id, status, created_at 
                FROM users 
                WHERE deleted_at IS NULL
                ORDER BY created_at DESC";
        $stmt = $this->userModel->conn->prepare($sql);
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $pageTitle = "Quản lý người dùng";
        $view = __DIR__ . '/../../views/admin/users/index.php';
        ob_start();
        include $view;
        $content = ob_get_clean();

        include __DIR__ . '/../../views/admin/layouts/layout_admin.php';
    }

    public function add() {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role_id = $_POST['role_id'] ?? 2;

            if (empty($username)) $errors[] = "Username không được để trống";
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email không hợp lệ";
            if (empty($password)) $errors[] = "Password không được để trống";
            if ($this->userModel->exists($username, $email)) $errors[] = "Username hoặc Email đã tồn tại";

            if (empty($errors)) {
                try {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $this->userModel->create([
                        'username' => $username,
                        'email' => $email,
                        'password' => $hashed,
                        'role_id' => $role_id
                    ]);

                    $_SESSION['flash_message'] = [
                        'type' => 'success',
                        'text' => 'Thêm người dùng thành công!'
                    ];
                    redirect('/admin/users/add');

                } catch (PDOException $e) {
                    $_SESSION['flash_message'] = [
                        'type' => 'error',
                        'text' => 'Lỗi khi thêm người dùng: ' . $e->getMessage()
                    ];
                    redirect('/admin/users/add');
                }
            } else {
                $_SESSION['flash_message'] = [
                    'type' => 'error',
                    'text' => implode('<br>', $errors)
                ];
            }
        }

        $pageTitle = "Thêm người dùng";
        $view = __DIR__ . '/../../views/admin/users/add.php';
        ob_start();
        include $view;
        $content = ob_get_clean();

        include __DIR__ . '/../../views/admin/layouts/layout_admin.php';
    }

    public function edit($userId) {
        $user = $this->userModel->getById($userId);
        if (!$user) {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'text' => 'Người dùng không tồn tại!'
            ];
            redirect('/admin/users');
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $full_name = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $role_id = $_POST['role_id'] ?? 2;
            $status = $_POST['status'] ?? 'active';

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Email không hợp lệ hoặc để trống";
            }

            if (empty($errors)) {
                try {
                    $this->userModel->updateInfo($userId, $full_name, $email, '', '');

                    $sql = "UPDATE users SET role_id = :role_id, status = :status WHERE user_id = :user_id";
                    $stmt = $this->userModel->conn->prepare($sql);
                    $stmt->execute([
                        'role_id' => $role_id,
                        'status' => $status,
                        'user_id' => $userId
                    ]);

                    $_SESSION['flash_message'] = [
                        'type' => 'success',
                        'text' => 'Cập nhật người dùng thành công!'
                    ];
                    redirect('/admin/users');

                } catch (PDOException $e) {
                    $_SESSION['flash_message'] = [
                        'type' => 'error',
                        'text' => 'Lỗi khi cập nhật user: ' . $e->getMessage()
                    ];
                }
            } else {
                $_SESSION['flash_message'] = [
                    'type' => 'error',
                    'text' => implode('<br>', $errors)
                ];
            }
        }

        $pageTitle = "Sửa người dùng";
        $view = __DIR__ . '/../../views/admin/users/edit.php';
        ob_start();
        include $view;
        $content = ob_get_clean();

        include __DIR__ . '/../../views/admin/layouts/layout_admin.php';
    }

    public function delete($userId) {
        try {
            $sql = "UPDATE users SET status='disabled', deleted_at = NOW() WHERE user_id = :user_id";
            $stmt = $this->userModel->conn->prepare($sql);
            $stmt->execute(['user_id' => $userId]);

            $_SESSION['flash_message'] = [
                'type' => 'success',
                'text' => 'Người dùng đã bị xóa mềm thành công!'
            ];

        } catch (PDOException $e) {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'text' => 'Lỗi khi xóa người dùng!'
            ];
        }

        redirect('/admin/users');
    }

    public function restore($userId) {
        try {
            $sql = "UPDATE users SET deleted_at = NULL, status='active' WHERE user_id = :user_id";
            $stmt = $this->userModel->conn->prepare($sql);
            $stmt->execute(['user_id' => $userId]);

            $_SESSION['flash_message'] = [
                'type' => 'success',
                'text' => 'Người dùng đã được khôi phục và kích hoạt lại!'
            ];

        } catch (PDOException $e) {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'text' => 'Lỗi khi khôi phục người dùng!'
            ];
        }

        redirect('/admin/users');
    }

    public function disable($userId) {
        try {
            $sql = "UPDATE users SET status = 'disabled' WHERE user_id = :user_id";
            $stmt = $this->userModel->conn->prepare($sql);
            $stmt->execute(['user_id' => $userId]);

            $_SESSION['flash_message'] = [
                'type' => 'success',
                'text' => 'Người dùng đã bị vô hiệu hóa!'
            ];

        } catch (PDOException $e) {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'text' => 'Lỗi khi vô hiệu hóa người dùng!'
            ];
        }

        redirect('/admin/users');
    }

    public function enable($userId) {
        try {
            $sql = "UPDATE users SET status = 'active' WHERE user_id = :user_id";
            $stmt = $this->userModel->conn->prepare($sql);
            $stmt->execute(['user_id' => $userId]);

            $_SESSION['flash_message'] = [
                'type' => 'success',
                'text' => 'Người dùng đã được kích hoạt lại!'
            ];

        } catch (PDOException $e) {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'text' => 'Lỗi khi kích hoạt người dùng!'
            ];
        }

        redirect('/admin/users');
    }

}
