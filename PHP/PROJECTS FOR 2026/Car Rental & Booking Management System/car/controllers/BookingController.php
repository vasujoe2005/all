<?php
class BookingController {
    private $conn;

    public function __construct() {
        require_once 'config/database.php';
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
            $_SESSION['error'] = 'Administrators are not allowed to make bookings.';
            header('Location: index.php?page=cars');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->createBooking();
        } else {
            $this->showBookingForm();
        }
    }

    private function showBookingForm() {
        $car_id = isset($_GET['car_id']) ? $_GET['car_id'] : null;
        if (!$car_id) {
            header('Location: index.php?page=cars');
            exit;
        }

        require_once 'models/Car.php';
        $car = new Car($this->conn);
        $car->id = $car_id;
        $car->getById();

        include 'views/booking_form.php';
    }

    private function createBooking() {
        $car_id = $_POST['car_id'];
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];

        // Validate dates
        $today = date('Y-m-d');
        if ($start_date < $today) {
            $_SESSION['error'] = 'Booking date cannot be in the past';
            header('Location: index.php?page=booking&car_id=' . $car_id);
            exit;
        }

        if (strtotime($start_date) >= strtotime($end_date)) {
            $_SESSION['error'] = 'End date must be after start date';
            header('Location: index.php?page=booking&car_id=' . $car_id);
            exit;
        }

        // Check availability
        require_once 'models/Car.php';
        $car = new Car($this->conn);
        $stmt = $car->getAvailableCars($start_date, $end_date);
        $available_cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $car_available = false;
        foreach ($available_cars as $available_car) {
            if ($available_car['id'] == $car_id) {
                $car_available = true;
                break;
            }
        }

        if (!$car_available) {
            $_SESSION['error'] = 'Car is not available for the selected dates';
            header('Location: index.php?page=booking&car_id=' . $car_id);
            exit;
        }

        // Calculate total
        $car->id = $car_id;
        $car->getById();
        $days = (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24);
        $total_price = $days * $car->price_per_day;

        // Create booking
        require_once 'models/Booking.php';
        $booking = new Booking($this->conn);
        $booking->user_id = $_SESSION['user_id'];
        $booking->car_id = $car_id;
        $booking->start_date = $start_date;
        $booking->end_date = $end_date;
        $booking->total_days = $days;
        $booking->total_price = $total_price;
        $booking->status = 'pending';

        if ($booking->create()) {
            $_SESSION['success'] = 'Booking created successfully';
            header('Location: index.php?page=dashboard');
        } else {
            $_SESSION['error'] = 'Failed to create booking';
            header('Location: index.php?page=booking&car_id=' . $car_id);
        }
    }

    public function cancel() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $booking_id = isset($_GET['id']) ? $_GET['id'] : null;
        if (!$booking_id) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        require_once 'models/Booking.php';
        $booking = new Booking($this->conn);
        $booking->id = $booking_id;
        $booking->user_id = $_SESSION['user_id'];

        if ($booking->cancel()) {
            $_SESSION['success'] = 'Booking cancelled successfully';
        } else {
            $_SESSION['error'] = 'Failed to cancel booking';
        }

        header('Location: index.php?page=dashboard');
    }

    public function adminBookings() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
            header('Location: index.php?page=login');
            exit;
        }

        require_once 'models/Booking.php';
        $booking = new Booking($this->conn);
        $stmt = $booking->getAllBookings();
        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        include 'views/admin_bookings.php';
    }

    public function updateStatus() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
            header('Location: index.php?page=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $booking_id = $_POST['booking_id'];
            $status = $_POST['status'];

            require_once 'models/Booking.php';
            $booking = new Booking($this->conn);
            $booking->id = $booking_id;
            $booking->status = $status;

            if ($booking->updateStatus()) {
                $_SESSION['success'] = 'Booking status updated successfully';
            } else {
                $_SESSION['error'] = 'Failed to update booking status';
            }
        }

        header('Location: index.php?page=admin&section=bookings');
    }

    public function receipt() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $booking_id = isset($_GET['id']) ? $_GET['id'] : null;
        if (!$booking_id) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        require_once 'models/Booking.php';
        $booking = new Booking($this->conn);
        $booking->id = $booking_id;
        $booking->getById();

        // Check if booking exists and belongs to user (or user is admin)
        if (!$booking->user_id || ($booking->user_id != $_SESSION['user_id'] && $_SESSION['role'] != 'admin')) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        include 'views/receipt.php';
    }
}
?>
