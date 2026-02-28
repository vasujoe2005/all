<?php
class AdminController {
    private $conn;

    public function __construct() {
        require_once 'config/database.php';
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function index() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
            header('Location: index.php?page=login');
            exit;
        }

        $section = isset($_GET['section']) ? $_GET['section'] : 'dashboard';

        switch ($section) {
            case 'dashboard':
                $this->dashboard();
                break;
            case 'cars':
                $this->cars();
                break;
            case 'bookings':
                $this->bookings();
                break;
            case 'users':
                $this->users();
                break;
            case 'reports':
                $this->reports();
                break;
            default:
                $this->dashboard();
                break;
        }
    }

    private function dashboard() {
        $stats = $this->getDashboardStats();
        $recent_bookings = $this->getRecentBookings();
        include 'views/admin_dashboard.php';
    }

    private function cars() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $action = $_POST['action'] ?? '';

            switch ($action) {
                case 'add':
                    $this->addCar();
                    break;
                case 'update':
                    $this->updateCar();
                    break;
                case 'delete':
                    $this->deleteCar();
                    break;
            }
        } elseif (isset($_GET['action']) && $_GET['action'] == 'get') {
            $this->getCarJson();
        } else {
            $cars = $this->getAllCars();
            include 'views/admin_cars.php';
        }
    }

    private function bookings() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action == 'update_status') {
                $this->updateBookingStatus();
            }
        } else {
            $bookings = $this->getAllBookings();
            include 'views/admin_bookings.php';
        }
    }

    private function users() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action == 'toggle_status') {
                $this->toggleUserStatus();
            }
        } else {
            $users = $this->getAllUsers();
            include 'views/admin_users.php';
        }
    }

    private function reports() {
        $total_revenue = $this->getTotalRevenue();
        $total_bookings = $this->getTotalBookings();
        $active_users = $this->getActiveUsersCount();
        $monthly_revenue = $this->getMonthlyRevenue();
        $most_rented_cars = $this->getMostRentedCars();
        include 'views/admin_reports.php';
    }

    private function getDashboardStats() {
        $stats = array();

        // Total cars
        $query = "SELECT COUNT(*) as total FROM cars";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['total_cars'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Active bookings
        $query = "SELECT COUNT(*) as total FROM bookings WHERE status IN ('confirmed', 'pending')";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['active_bookings'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Completed bookings
        $query = "SELECT COUNT(*) as total FROM bookings WHERE status = 'completed'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['completed_bookings'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Revenue
        $query = "SELECT SUM(total_price) as revenue FROM bookings WHERE status = 'completed'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['revenue'] ?? 0;

        return $stats;
    }

    private function getRecentBookings() {
        $query = "SELECT b.*, u.name as customer_name, CONCAT(c.year, ' ', c.brand, ' ', c.model) as car_details
                  FROM bookings b
                  JOIN users u ON b.user_id = u.id
                  JOIN cars c ON b.car_id = c.id
                  ORDER BY b.created_at DESC LIMIT 5";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getAllCars() {
        $query = "SELECT c.*, ci.image_path 
                  FROM cars c 
                  LEFT JOIN car_images ci ON c.id = ci.car_id AND ci.is_primary = 1
                  GROUP BY c.id
                  ORDER BY c.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function addCar() {
        $brand = $_POST['brand'];
        $model = $_POST['model'];
        $year = $_POST['year'];
        $type = $_POST['type'];
        $fuel_type = $_POST['fuel_type'];
        $mileage = $_POST['mileage'];
        $seating_capacity = $_POST['seating_capacity'];
        $price_per_day = $_POST['price_per_day'];
        $availability_status = $_POST['availability_status'];
        $description = $_POST['description'];

        try {
            $this->conn->beginTransaction();

            $query = "INSERT INTO cars (brand, model, year, type, fuel_type, mileage, seating_capacity, price_per_day, availability_status, description)
                      VALUES (:brand, :model, :year, :type, :fuel_type, :mileage, :seating_capacity, :price_per_day, :availability_status, :description)";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':brand', $brand);
            $stmt->bindParam(':model', $model);
            $stmt->bindParam(':year', $year);
            $stmt->bindParam(':type', $type);
            $stmt->bindParam(':fuel_type', $fuel_type);
            $stmt->bindParam(':mileage', $mileage);
            $stmt->bindParam(':seating_capacity', $seating_capacity);
            $stmt->bindParam(':price_per_day', $price_per_day);
            $stmt->bindParam(':availability_status', $availability_status);
            $stmt->bindParam(':description', $description);

            $stmt->execute();
            $car_id = $this->conn->lastInsertId();

            $this->handleImageUpload($car_id);

            $this->conn->commit();
            $_SESSION['success'] = 'Car added successfully';
        } catch (Exception $e) {
            $this->conn->rollBack();
            $_SESSION['error'] = 'Failed to add car: ' . $e->getMessage();
        }

        header('Location: index.php?page=admin&section=cars');
        exit;
    }

    private function updateCar() {
        $id = $_POST['id'];
        $brand = $_POST['brand'];
        $model = $_POST['model'];
        $year = $_POST['year'];
        $type = $_POST['type'];
        $fuel_type = $_POST['fuel_type'];
        $mileage = $_POST['mileage'];
        $seating_capacity = $_POST['seating_capacity'];
        $price_per_day = $_POST['price_per_day'];
        $availability_status = $_POST['availability_status'];
        $description = $_POST['description'];

        $query = "UPDATE cars SET brand=:brand, model=:model, year=:year, type=:type, fuel_type=:fuel_type,
                  mileage=:mileage, seating_capacity=:seating_capacity, price_per_day=:price_per_day,
                  availability_status=:availability_status, description=:description WHERE id=:id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':brand', $brand);
        $stmt->bindParam(':model', $model);
        $stmt->bindParam(':year', $year);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':fuel_type', $fuel_type);
        $stmt->bindParam(':mileage', $mileage);
        $stmt->bindParam(':seating_capacity', $seating_capacity);
        $stmt->bindParam(':price_per_day', $price_per_day);
        $stmt->bindParam(':availability_status', $availability_status);
        $stmt->bindParam(':description', $description);

        if ($stmt->execute()) {
            if ((isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) || !empty($_POST['image_url'])) {
                $this->handleImageUpload($id);
            }
            $_SESSION['success'] = 'Car updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update car';
        }

        header('Location: index.php?page=admin&section=cars');
        exit;
    }

    private function deleteCar() {
        $id = $_POST['id'];

        $query = "DELETE FROM cars WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Car deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete car';
        }

        header('Location: index.php?page=admin&section=cars');
        exit;
    }

    private function getCarJson() {
        $id = $_GET['id'];
        $query = "SELECT * FROM cars WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $car = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($car) {
            $query_images = "SELECT * FROM car_images WHERE car_id = :id AND is_primary = 1";
            $stmt_images = $this->conn->prepare($query_images);
            $stmt_images->bindParam(':id', $id);
            $stmt_images->execute();
            $primary_image = $stmt_images->fetch(PDO::FETCH_ASSOC);
            
            if ($primary_image) {
                $car['image_path'] = $primary_image['image_path'];
            } else {
                 // Fallback to any image
                $query_images = "SELECT * FROM car_images WHERE car_id = :id LIMIT 1";
                $stmt_images = $this->conn->prepare($query_images);
                $stmt_images->bindParam(':id', $id);
                $stmt_images->execute();
                $any_image = $stmt_images->fetch(PDO::FETCH_ASSOC);
                $car['image_path'] = $any_image ? $any_image['image_path'] : null;
            }
        }

        header('Content-Type: application/json');
        echo json_encode($car);
        exit;
    }

    private function getAllBookings() {
        $status_filter = isset($_GET['status']) ? $_GET['status'] : '';
        $date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
        $date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';

        $query = "SELECT b.*, u.name as customer_name, CONCAT(c.year, ' ', c.brand, ' ', c.model) as car_details
                  FROM bookings b
                  JOIN users u ON b.user_id = u.id
                  JOIN cars c ON b.car_id = c.id";

        $conditions = array();
        $params = array();

        if (!empty($status_filter)) {
            $conditions[] = "b.status = :status";
            $params[':status'] = $status_filter;
        }

        if (!empty($date_from)) {
            $conditions[] = "b.start_date >= :date_from";
            $params[':date_from'] = $date_from;
        }

        if (!empty($date_to)) {
            $conditions[] = "b.end_date <= :date_to";
            $params[':date_to'] = $date_to;
        }

        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        $query .= " ORDER BY b.created_at DESC";

        $stmt = $this->conn->prepare($query);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function updateBookingStatus() {
        $booking_id = $_POST['booking_id'];
        $status = $_POST['status'];

        $query = "UPDATE bookings SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $booking_id);
        $stmt->bindParam(':status', $status);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Booking status updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update booking status';
        }

        header('Location: index.php?page=admin&section=bookings');
        exit;
    }

    private function getAllUsers() {
        $query = "SELECT id, name, email, phone, role, status, created_at FROM users ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function toggleUserStatus() {
        $user_id = $_POST['user_id'];
        $current_status = $_POST['current_status'];
        $new_status = ($current_status == 'active') ? 'blocked' : 'active';

        $query = "UPDATE users SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $user_id);
        $stmt->bindParam(':status', $new_status);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'User status updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update user status';
        }

        header('Location: index.php?page=admin&section=users');
        exit;
    }

    private function getTotalRevenue() {
        $query = "SELECT SUM(total_price) as revenue FROM bookings WHERE status = 'completed'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['revenue'] ?? 0;
    }

    private function getTotalBookings() {
        $query = "SELECT COUNT(*) as total FROM bookings";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    private function getActiveUsersCount() {
        $query = "SELECT COUNT(*) as total FROM users WHERE status = 'active'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    private function getMonthlyRevenue() {
        $query = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_price) as revenue
                  FROM bookings
                  WHERE status = 'completed'
                  GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                  ORDER BY month DESC LIMIT 12";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getMostRentedCars() {
        $query = "SELECT CONCAT(c.year, ' ', c.brand, ' ', c.model) as car_details, COUNT(b.id) as booking_count
                  FROM cars c
                  LEFT JOIN bookings b ON c.id = b.car_id AND b.status = 'completed'
                  GROUP BY c.id, c.year, c.brand, c.model
                  ORDER BY booking_count DESC LIMIT 10";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    private function handleImageUpload($car_id) {
        $image_path = '';
        $is_valid = false;

        // Check for file upload
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $filename = $_FILES['image_file']['name'];
            $filetype = $_FILES['image_file']['type'];
            $filesize = $_FILES['image_file']['size'];
            
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $new_filename = uniqid() . '.' . $ext;
                $upload_dir = 'uploads/cars/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_dir . $new_filename)) {
                    $image_path = $upload_dir . $new_filename;
                    $is_valid = true;
                }
            }
        } 
        // Check for URL
        elseif (!empty($_POST['image_url'])) {
            $image_path = $_POST['image_url'];
            $is_valid = true;
        }

        if ($is_valid) {
            // Set all existing images to non-primary
            $update_query = "UPDATE car_images SET is_primary = 0 WHERE car_id = :car_id";
            $update_stmt = $this->conn->prepare($update_query);
            $update_stmt->bindParam(':car_id', $car_id);
            $update_stmt->execute();

            // Insert new image as primary
            $query = "INSERT INTO car_images (car_id, image_path, is_primary) VALUES (:car_id, :image_path, 1)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':car_id', $car_id);
            $stmt->bindParam(':image_path', $image_path);
            $stmt->execute();
        }
    }
}
?>
