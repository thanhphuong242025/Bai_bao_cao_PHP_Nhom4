<?php
require_once __DIR__ . '/../../models/Destination.php';

class DestinationController {
    public function index() {
        $model = new Destination();
        $destinations = $model->getAll();
        $pageTitle = "Danh sách điểm đến";

       
        $viewFile = __DIR__ . '/../../views/user/destinations/index.php';

        ob_start();
        include $viewFile;
        $content = ob_get_clean();

        include __DIR__ . '/../../views/user/layouts/layout_user.php';
    }
}
