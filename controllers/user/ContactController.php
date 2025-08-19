<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__.'/../../helpers/functions.php';
require_once __DIR__.'/../../models/Contact.php';

class ContactController {
    private $contactModel;

    public function __construct() {
        $this->contactModel = new Contact();
    }

    public function index() {
        $errors = [];
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $message = trim($_POST['message'] ?? '');

            if (!$name) $errors[] = "Tên không được để trống";
            if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email không hợp lệ";
            if (!$message) $errors[] = "Nội dung không được để trống";

            if (empty($errors)) {
                $data = compact('name','email','phone','message');
                if ($this->contactModel->add($data)) {
                    $success = "Gửi liên hệ thành công! Chúng tôi sẽ phản hồi sớm.";
                } else {
                    $errors[] = "Gửi liên hệ thất bại, vui lòng thử lại.";
                }
            }
        }

        $pageTitle = "Liên hệ";
        $view = __DIR__.'/../../views/user/contacts/index.php';
        ob_start();
        include $view;
        $content = ob_get_clean();
        include __DIR__.'/../../views/user/layouts/layout_user.php';
    }
}
