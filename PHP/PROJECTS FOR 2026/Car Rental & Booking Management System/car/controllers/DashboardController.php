<?php
class DashboardController {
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

        if ($_SESSION['role'] == 'admin') {
            header('Location: index.php?page=admin');
            exit;
        }

        // Get user bookings
        $query = "SELECT b.*, CONCAT(c.year, ' ', c.brand, ' ', c.model) as car_details
                  FROM bookings b
                  JOIN cars c ON b.car_id = c.id
                  WHERE b.user_id = :user_id
                  ORDER BY b.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        $stmt->execute();
        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        include 'views/dashboard.php';
    }
}
?>
