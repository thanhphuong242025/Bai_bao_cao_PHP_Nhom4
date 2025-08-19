<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/functions.php';

class AuthController {
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        if (session_status() === PHP_SESSION_NONE) session_start();
    }

    public function login() {
        if (isAdminLoggedIn()) {
            redirect('/admin/dashboard');
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username AND role_id = 1 LIMIT 1");
            $stmt->execute([':username' => $username]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['user'] = $admin;
                redirect('/admin/dashboard');
            } else {
                $error = "Tài khoản hoặc mật khẩu không đúng";
            }
        }

        ob_start();
        require __DIR__ . '/../../views/admin/auth/login.php';
        $content = ob_get_clean();
        require __DIR__ . '/../../views/admin/layouts/layout_admin.php';
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        unset($_SESSION['user']);
        session_destroy();
        redirect('/admin');
    }
}
