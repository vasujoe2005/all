<?php
class CarController {
    private $conn;

    public function __construct() {
        require_once 'config/database.php';
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function index() {
        require_once 'models/Car.php';
        $car = new Car($this->conn);

        // Get filter parameters
        $filters = array();
        if (isset($_GET['type']) && !empty($_GET['type'])) {
            $filters['type'] = $_GET['type'];
        }
        if (isset($_GET['brand']) && !empty($_GET['brand'])) {
            $filters['brand'] = $_GET['brand'];
        }
        if (isset($_GET['min_price']) && !empty($_GET['min_price'])) {
            $filters['min_price'] = $_GET['min_price'];
        }
        if (isset($_GET['max_price']) && !empty($_GET['max_price'])) {
            $filters['max_price'] = $_GET['max_price'];
        }

        if (!empty($filters)) {
            $stmt = $car->getFilteredCars($filters);
        } else {
            $stmt = $car->getAll();
        }

        $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

        include 'views/cars.php';
    }
}
?>
