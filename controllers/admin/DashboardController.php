<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../../helpers/functions.php';
require_once __DIR__ . '/../../models/Dashboard.php';

class DashboardController {
    private $dashboardModel;

    public function __construct() {
        if (!isAdminLoggedIn()) redirect('/admin');

        $this->dashboardModel = new Dashboard();
    }

    public function index() {
        $totalUsers = $this->dashboardModel->getTotalUsers();
        $totalBookings = $this->dashboardModel->getTotalBookings();
        $totalTours = $this->dashboardModel->getTotalTours();
        $totalRevenue = $this->dashboardModel->getTotalRevenue();

        $usersMonthly = $this->dashboardModel->getUsersMonthly();
        $bookingsMonthly = $this->dashboardModel->getBookingsMonthly();
        $toursMonthly = $this->dashboardModel->getToursMonthly();
        $revenueMonthly = $this->dashboardModel->getRevenueMonthly();

        $pageTitle = "Dashboard Admin";
        $view = __DIR__ . '/../../views/admin/dashboard/index.php';

        ob_start();
        include $view;
        $content = ob_get_clean();

        include __DIR__ . '/../../views/admin/layouts/layout_admin.php';
    }
}
