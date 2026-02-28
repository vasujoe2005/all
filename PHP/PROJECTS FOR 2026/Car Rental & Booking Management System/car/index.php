<?php
session_start();
require_once 'config/database.php';

// Simple routing
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {
    case 'login':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;
    case 'register':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        $controller->register();
        break;
    case 'dashboard':
        require_once 'controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;
    case 'admin':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->index();
        break;
    case 'logout':
        session_destroy();
        header('Location: index.php');
        exit;
        break;
    case 'cars':
        require_once 'controllers/CarController.php';
        $controller = new CarController();
        $controller->index();
        break;
    case 'booking':
        require_once 'controllers/BookingController.php';
        $controller = new BookingController();
        $controller->index();
        break;
    case 'booking_cancel':
        require_once 'controllers/BookingController.php';
        $controller = new BookingController();
        $controller->cancel();
        break;
    case 'receipt':
        require_once 'controllers/BookingController.php';
        $controller = new BookingController();
        $controller->receipt();
        break;
    case 'profile':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        $controller->profile();
        break;
    default:
        require_once 'controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;
}
?>
