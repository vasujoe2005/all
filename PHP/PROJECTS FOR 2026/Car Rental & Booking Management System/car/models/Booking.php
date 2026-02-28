<?php
class Booking {
    private $conn;
    private $table_name = "bookings";

    public $id;
    public $user_id;
    public $car_id;
    public $start_date;
    public $end_date;
    public $total_days;
    public $total_price;
    public $status;
    public $created_at;
    public $car_details;
    public $customer_name;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET user_id=:user_id, car_id=:car_id, start_date=:start_date, end_date=:end_date, total_days=:total_days, total_price=:total_price, status=:status";

        $stmt = $this->conn->prepare($query);

        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->car_id = htmlspecialchars(strip_tags($this->car_id));
        $this->start_date = htmlspecialchars(strip_tags($this->start_date));
        $this->end_date = htmlspecialchars(strip_tags($this->end_date));
        $this->total_days = htmlspecialchars(strip_tags($this->total_days));
        $this->total_price = htmlspecialchars(strip_tags($this->total_price));
        $this->status = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":car_id", $this->car_id);
        $stmt->bindParam(":start_date", $this->start_date);
        $stmt->bindParam(":end_date", $this->end_date);
        $stmt->bindParam(":total_days", $this->total_days);
        $stmt->bindParam(":total_price", $this->total_price);
        $stmt->bindParam(":status", $this->status);

        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function getAllBookings() {
        $query = "SELECT b.*, u.name as customer_name, CONCAT(c.year, ' ', c.brand, ' ', c.model) as car_details
                  FROM " . $this->table_name . " b
                  JOIN users u ON b.user_id = u.id
                  JOIN cars c ON b.car_id = c.id
                  ORDER BY b.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function getById() {
        $query = "SELECT b.*, u.name as customer_name, CONCAT(c.year, ' ', c.brand, ' ', c.model) as car_details
                  FROM " . $this->table_name . " b
                  JOIN users u ON b.user_id = u.id
                  JOIN cars c ON b.car_id = c.id
                  WHERE b.id = ? LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->user_id = $row['user_id'];
        $this->car_id = $row['car_id'];
        $this->start_date = $row['start_date'];
        $this->end_date = $row['end_date'];
        $this->total_days = $row['total_days'];
        $this->total_price = $row['total_price'];
        $this->status = $row['status'];
        $this->created_at = $row['created_at'];
        $this->car_details = $row['car_details'];
        $this->customer_name = $row['customer_name'];
    }

    public function updateStatus() {
        $query = "UPDATE " . $this->table_name . " SET status=:status WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $this->status = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function cancel() {
        $query = "UPDATE " . $this->table_name . " SET status='cancelled' WHERE id=:id AND user_id=:user_id AND status='pending'";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":user_id", $this->user_id);

        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function getUserBookings($user_id) {
        $query = "SELECT b.*, CONCAT(c.year, ' ', c.brand, ' ', c.model) as car_details
                  FROM " . $this->table_name . " b
                  JOIN cars c ON b.car_id = c.id
                  WHERE b.user_id = :user_id
                  ORDER BY b.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFilteredBookings($filters = []) {
        $query = "SELECT b.*, u.name as customer_name, CONCAT(c.year, ' ', c.brand, ' ', c.model) as car_details
                  FROM " . $this->table_name . " b
                  JOIN users u ON b.user_id = u.id
                  JOIN cars c ON b.car_id = c.id
                  WHERE 1=1";

        $params = [];

        if (!empty($filters['status'])) {
            $query .= " AND b.status = :status";
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['date_from'])) {
            $query .= " AND b.start_date >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $query .= " AND b.end_date <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }

        $query .= " ORDER BY b.created_at DESC";

        $stmt = $this->conn->prepare($query);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
