<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../helpers/functions.php';
require_once __DIR__ . '/../../models/Contact.php';
require_once __DIR__ . '/../../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class ContactsController {
    private $contactModel;

    public function __construct() {
        if (!isAdminLoggedIn()) redirect('/admin');
        $this->contactModel = new Contact();
    }

    public function index() {
        $contacts = $this->contactModel->getAllUnread(); 

        $pageTitle = "Quản lý phản hồi";
        $view = __DIR__ . '/../../views/admin/contacts/index.php';
        ob_start();
        include $view;
        $content = ob_get_clean();
        include __DIR__ . '/../../views/admin/layouts/layout_admin.php';
    }

    public function view($contactId) {
        $contact = $this->contactModel->getById($contactId);
        if (!$contact) {
            echo "Liên hệ không tồn tại"; exit;
        }

        $errors = [];
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $subject = $_POST['subject'] ?? '';
            $message = $_POST['message'] ?? '';

            if (empty($subject) || empty($message)) {
                $errors[] = "Subject và nội dung không được để trống";
            } else {
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->CharSet    = 'UTF-8';   
                    $mail->Encoding   = 'base64';
                    $mail->isHTML(true); 
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'phuongg6324@gmail.com'; 
                    $mail->Password   = 'lrgkdaibbpjfwuzg';    
                    $mail->SMTPSecure = 'tls';
                    $mail->Port       = 587;

                    $mail->setFrom('phuongg6324@gmail.com', 'Admin');
                    $mail->addAddress($contact['email'], $contact['name']);

                    $mail->Subject = $subject;
                    $mail->Body    = $message;

                    $mail->send();
                    $success = "Mail đã gửi thành công đến {$contact['email']}";

                    $this->contactModel->updateStatus($contactId, 'read');
                } catch (Exception $e) {
                    $errors[] = "Mail gửi thất bại: {$mail->ErrorInfo}";
                }
            }
        }

        $pageTitle = "Chi tiết phản hồi";
        $view = __DIR__ . '/../../views/admin/contacts/view.php';
        ob_start();
        include $view;
        $content = ob_get_clean();
        include __DIR__ . '/../../views/admin/layouts/layout_admin.php';
    }

    public function delete($contactId) {
        $sql = "DELETE FROM contacts WHERE contact_id=:id";
        $stmt = $this->contactModel->conn->prepare($sql);
        $stmt->execute(['id'=>$contactId]);
        redirect('/admin/contacts');
    }
}
