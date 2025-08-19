<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function register() {
        $errors = [];
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if (empty($username)) $errors[] = 'Tên đăng nhập không được để trống';
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ';
            if (empty($password)) $errors[] = 'Mật khẩu không được để trống';
            if ($password !== $confirm_password) $errors[] = 'Mật khẩu xác nhận không khớp';

            if (!$errors && $this->userModel->exists($username, $email)) {
                $errors[] = 'Tên đăng nhập hoặc email đã được sử dụng';
            }

            if (!$errors) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $createData = [
                    'username' => $username,
                    'email' => $email,
                    'password' => $hash,
                    'role_id' => 2,     
                    'status'  => 'inactive' 
                ];

                $result = $this->userModel->create($createData);

                if ($result) {
                    $success = 'Đăng ký thành công! .';
                    header('Location: /login');
                } else {
                    $errors[] = 'Có lỗi xảy ra, vui lòng thử lại.';
                }
            }
        }

        $view = __DIR__ . '/../../views/user/auth/register.php';
        ob_start();
        include $view;
        $content = ob_get_clean();
        include_once __DIR__ . '/../../views/user/layouts/layout_user.php';
    }

    public function login() {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username_or_email = trim($_POST['username_or_email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($username_or_email) || empty($password)) {
                $errors[] = 'Vui lòng nhập đầy đủ thông tin.';
            }

            if (!$errors) {
                $user = $this->userModel->findByUsernameOrEmail($username_or_email);

                if ($user && password_verify($password, $user['password'])) {
                    if ($user['role_id'] != 2) {
                        $errors[] = 'Trang này chỉ dành cho người dùng. Vui lòng đăng nhập trang admin.';
                    } elseif ($user['status'] !== 'active') {
                        $errors[] = 'Tài khoản chưa được kích hoạt hoặc đã bị vô hiệu hóa.';
                    } else {
                        $_SESSION['user'] = [
                            'user_id'   => $user['user_id'],
                            'username'  => $user['username'],
                            'full_name' => $user['full_name'],
                            'role_id'   => $user['role_id'],
                            'avatar'    => $user['avatar']
                        ];

                        header('Location: /'); 
                        exit;
                    }
                } else {
                    $errors[] = 'Tên đăng nhập/email hoặc mật khẩu không đúng.';
                }
            }
        }

        $view = __DIR__ . '/../../views/user/auth/login.php';
        ob_start();
        include $view;
        $content = ob_get_clean();
        include_once __DIR__ . '/../../views/user/layouts/layout_user.php';
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header('Location: /');
        exit;
    }
}
