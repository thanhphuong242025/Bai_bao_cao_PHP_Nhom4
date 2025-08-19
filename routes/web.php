<?php
session_start();
require_once __DIR__ . '/../helpers/functions.php';

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim($requestUri, '/');
if ($path === '') $path = '/';

switch ($path) {

    case '/':
    case '/home':
        require_once __DIR__ . '/../controllers/user/HomeController.php';
        $ctrl = new HomeController();
        $ctrl->index();
        break;

    case '/tours':
        require_once __DIR__ . '/../controllers/user/TourController.php';
        $ctrl = new TourController();
        $ctrl->index();
        break;

    case '/diem-den':
    require_once __DIR__ . '/../controllers/user/DestinationController.php';
    $ctrl = new DestinationController();
    $ctrl->index();
    break;

    case '/tours/search':
        require_once __DIR__ . '/../controllers/user/TourController.php';
        $tourCtrl = new TourController();
        $tourCtrl->search(); 
        break;

    case '/gioi-thieu':
        require_once __DIR__ . '/../controllers/user/IntroductionController.php';
        $ctrl = new IntroductionController();
        $ctrl->index();
        break;


case (preg_match('#^/tours/destination/(\d+)$#', $path, $matches) ? true : false):
    require_once __DIR__ . '/../controllers/user/TourController.php';
    $ctrl = new TourController();
    $ctrl->byDestination($matches[1]); 
    break;
    case '/login':
        require_once __DIR__ . '/../controllers/user/AuthController.php';
        $auth = new AuthController();
        $auth->login();
        break;

    case '/register':
        require_once __DIR__ . '/../controllers/user/AuthController.php';
        $auth = new AuthController();
        $auth->register();
        break;

    case '/logout':
        require_once __DIR__ . '/../controllers/user/AuthController.php';
        $auth = new AuthController();
        $auth->logout();
        break;

    case '/profile/view':
        require_once __DIR__ . '/../controllers/user/ProfileController.php';
        $profile = new ProfileController();
        $profile->handleRequest();
        break;
    case '/profile/lstour':
        require_once __DIR__ . '/../controllers/user/ProfileController.php';
        $profile = new ProfileController();
        $profile->lstour(); 
        break;

    case '/contacts':
        require_once __DIR__ . '/../controllers/user/ContactController.php';
        $contactCtrl = new ContactController();
        $contactCtrl->index();
        break;

    case (preg_match('#^/tour/(\d+)$#', $path, $matches) ? true : false):
        require_once __DIR__ . '/../controllers/user/TourController.php';
        $tourCtrl = new TourController();
        $tourCtrl->detail($matches[1]);
        break;

    case (preg_match('#^/tour/(\d+)/book$#', $path, $matches) ? true : false):
        require_once __DIR__ . '/../controllers/user/BookingController.php';
    $bookingCtrl = new BookingController();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $bookingCtrl->submitBooking($matches[1]);
        } else {
            $bookingCtrl->showForm($matches[1]);
        }
        break;

    case (preg_match('#^/tour/(\d+)/booking-success$#', $path, $matches) ? true : false):
        require_once __DIR__ . '/../controllers/user/BookingController.php';
        $bookingCtrl = new BookingController();


        $booking_id = $_GET['bid'] ?? null;
        if(!$booking_id){
            die("Booking ID không hợp lệ");
        }

        $bookingCtrl->success($booking_id); 
        break;

    case '/admin':
        require_once __DIR__ . '/../controllers/admin/AuthController.php';
        $auth = new AuthController();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth->login();
        } else {
         
            if (isAdminLoggedIn()) {
                redirect('/admin/dashboard');
            } else {
                require_once __DIR__ . '/../views/admin/auth/login.php';
            }
        }
        break;


    case '/admin/dashboard':
        require_once __DIR__ . '/../controllers/admin/DashboardController.php';
        $dashboard = new DashboardController();
        $dashboard->index();
        break;

    case '/admin/users':
        require_once __DIR__ . '/../controllers/admin/UsersController.php';
        $userCtrl = new UsersController();
        $userCtrl->index();
        break;

    case '/admin/users/add':
        require_once __DIR__ . '/../controllers/admin/UsersController.php';
        $userCtrl = new UsersController();
        $userCtrl->add();
        break;

    case (preg_match('#^/admin/users/edit/(\d+)$#', $path, $matches) ? true : false):
        require_once __DIR__ . '/../controllers/admin/UsersController.php';
        $userCtrl = new UsersController();
        $userCtrl->edit($matches[1]);
        break;

    case (preg_match('#^/admin/users/delete/(\d+)$#', $path, $matches) ? true : false):
        require_once __DIR__ . '/../controllers/admin/UsersController.php';
        $userCtrl = new UsersController();
        $userCtrl->delete($matches[1]);
        break;

    case '/admin/destinations':
        require_once __DIR__ . '/../controllers/admin/DestinationsController.php';
        $destCtrl = new DestinationsController();
        $destCtrl->index();
        break;

    case '/admin/destinations/add':
        require_once __DIR__ . '/../controllers/admin/DestinationsController.php';
        $destCtrl = new DestinationsController();
        $destCtrl->add();
        break;

    case (preg_match('#^/admin/destinations/edit/(\d+)$#', $path, $matches) ? true : false):
        require_once __DIR__ . '/../controllers/admin/DestinationsController.php';
        $destCtrl = new DestinationsController();
        $destCtrl->edit($matches[1]);
        break;

    case (preg_match('#^/admin/destinations/delete/(\d+)$#', $path, $matches) ? true : false):
        require_once __DIR__ . '/../controllers/admin/DestinationsController.php';
        $destCtrl = new DestinationsController();
        $destCtrl->delete($matches[1]);
        break;

    case '/admin/tour_categories':
        require_once __DIR__ . '/../controllers/admin/TourCategoriesController.php';
        $catCtrl = new TourCategoriesController();
        $catCtrl->index();
        break;

    case '/admin/tour_categories/add':
        require_once __DIR__ . '/../controllers/admin/TourCategoriesController.php';
        $catCtrl = new TourCategoriesController();
        $catCtrl->add();
        break;

    case (preg_match('#^/admin/tour_categories/edit/(\d+)$#', $path, $matches) ? true : false):
        require_once __DIR__ . '/../controllers/admin/TourCategoriesController.php';
        $catCtrl = new TourCategoriesController();
        $catCtrl->edit($matches[1]);
        break;

    case (preg_match('#^/admin/tour_categories/delete/(\d+)$#', $path, $matches) ? true : false):
        require_once __DIR__ . '/../controllers/admin/TourCategoriesController.php';
        $catCtrl = new TourCategoriesController();
        $catCtrl->delete($matches[1]);
        break;
   
    case '/admin/tours':
        require_once __DIR__ . '/../controllers/admin/ToursController.php';
        $tourCtrl = new ToursController();
        $tourCtrl->index();
        break;

    case '/admin/tours/add':
        require_once __DIR__ . '/../controllers/admin/ToursController.php';
        $tourCtrl = new ToursController();
        $tourCtrl->add();
        break;

    case (preg_match('#^/admin/tours/edit/(\d+)$#', $path, $matches) ? true : false):
        require_once __DIR__ . '/../controllers/admin/ToursController.php';
        $tourCtrl = new ToursController();
        $tourCtrl->edit($matches[1]);
        break;
     case (preg_match('#^/admin/tours/view/(\d+)$#', $path, $matches) ? true : false):
        require_once __DIR__ . '/../controllers/admin/ToursController.php';
        $tourCtrl = new ToursController();
        $tourCtrl->view($matches[1]);
        break;

    case (preg_match('#^/admin/tours/delete/(\d+)$#', $path, $matches) ? true : false):
        require_once __DIR__ . '/../controllers/admin/ToursController.php';
        $tourCtrl = new ToursController();
        $tourCtrl->delete($matches[1]);
        break;

    case '/admin/bookings':
        require_once __DIR__ . '/../controllers/admin/BookingsController.php';
        $bookingCtrl = new BookingsController();
        $bookingCtrl->index();
        break;

    case (preg_match('#^/admin/bookings/view/(\d+)$#', $path, $matches) ? true : false):
        require_once __DIR__ . '/../controllers/admin/BookingsController.php';
        $bookingCtrl = new BookingsController();
        $bookingCtrl->view($matches[1]);
        break;

    case (preg_match('#^/admin/bookings/edit/(\d+)$#', $path, $matches) ? true : false):
        require_once __DIR__ . '/../controllers/admin/BookingsController.php';
        $bookingCtrl = new BookingsController();
        $bookingCtrl->edit($matches[1]);
        break;

    case (preg_match('#^/admin/bookings/delete/(\d+)$#', $path, $matches) ? true : false):
        require_once __DIR__ . '/../controllers/admin/BookingsController.php';
        $bookingCtrl = new BookingsController();
        $bookingCtrl->delete($matches[1]);
        break;

    case '/admin/contacts':
        require_once __DIR__.'/../controllers/admin/ContactsController.php';
        $ctrl = new ContactsController();
        $ctrl->index();
        break;

    case (preg_match('#^/admin/contacts/view/(\d+)$#', $path, $matches) ? true : false):
        require_once __DIR__.'/../controllers/admin/ContactsController.php';
        $ctrl = new ContactsController();
        $ctrl->view($matches[1]);
        break;

    case (preg_match('#^/admin/contacts/delete/(\d+)$#', $path, $matches) ? true : false):
        require_once __DIR__.'/../controllers/admin/ContactsController.php';
        $ctrl = new ContactsController();
        $ctrl->delete($matches[1]);
        break;

    case '/admin/logout':
        require_once __DIR__ . '/../controllers/admin/AuthController.php';
        $auth = new AuthController();
        $auth->logout();
        break;

    default:
        http_response_code(404);
        echo "404 - Không tìm thấy trang";
        break;
}
