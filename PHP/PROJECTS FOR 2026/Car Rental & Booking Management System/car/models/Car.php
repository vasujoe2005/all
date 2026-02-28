<?php
class Car {
    private $conn;
    private $table_name = "cars";

    public $id;
    public $brand;
    public $model;
    public $year;
    public $type;
    public $mileage;
    public $fuel_type;
    public $seating_capacity;
    public $price_per_day;
    public $availability_status;
    public $description;
    public $created_at;
    public $image_path;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET brand=:brand, model=:model, year=:year, type=:type, mileage=:mileage, fuel_type=:fuel_type, seating_capacity=:seating_capacity, price_per_day=:price_per_day, availability_status=:availability_status, description=:description";

        $stmt = $this->conn->prepare($query);

        $this->brand = htmlspecialchars(strip_tags($this->brand));
        $this->model = htmlspecialchars(strip_tags($this->model));
        $this->year = htmlspecialchars(strip_tags($this->year));
        $this->type = htmlspecialchars(strip_tags($this->type));
        $this->mileage = htmlspecialchars(strip_tags($this->mileage));
        $this->fuel_type = htmlspecialchars(strip_tags($this->fuel_type));
        $this->seating_capacity = htmlspecialchars(strip_tags($this->seating_capacity));
        $this->price_per_day = htmlspecialchars(strip_tags($this->price_per_day));
        $this->availability_status = htmlspecialchars(strip_tags($this->availability_status));
        $this->description = htmlspecialchars(strip_tags($this->description));

        $stmt->bindParam(":brand", $this->brand);
        $stmt->bindParam(":model", $this->model);
        $stmt->bindParam(":year", $this->year);
        $stmt->bindParam(":type", $this->type);
        $stmt->bindParam(":mileage", $this->mileage);
        $stmt->bindParam(":fuel_type", $this->fuel_type);
        $stmt->bindParam(":seating_capacity", $this->seating_capacity);
        $stmt->bindParam(":price_per_day", $this->price_per_day);
        $stmt->bindParam(":availability_status", $this->availability_status);
        $stmt->bindParam(":description", $this->description);

        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function getAll() {
        $query = "SELECT c.*, 
                  (SELECT image_path FROM car_images ci WHERE ci.car_id = c.id ORDER BY ci.is_primary DESC, ci.id DESC LIMIT 1) as image_path 
                  FROM " . $this->table_name . " c ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function getById() {
        $query = "SELECT c.*, 
                  (SELECT image_path FROM car_images ci WHERE ci.car_id = c.id ORDER BY ci.is_primary DESC, ci.id DESC LIMIT 1) as image_path 
                  FROM " . $this->table_name . " c WHERE c.id = ? LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->brand = $row['brand'];
            $this->model = $row['model'];
            $this->year = $row['year'];
            $this->type = $row['type'];
            $this->mileage = $row['mileage'];
            $this->fuel_type = $row['fuel_type'];
            $this->seating_capacity = $row['seating_capacity'];
            $this->price_per_day = $row['price_per_day'];
            $this->availability_status = $row['availability_status'];
            $this->description = $row['description'];
            $this->created_at = $row['created_at'];
            $this->image_path = $row['image_path'];
        }
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET brand=:brand, model=:model, year=:year, type=:type, mileage=:mileage, fuel_type=:fuel_type, seating_capacity=:seating_capacity, price_per_day=:price_per_day, availability_status=:availability_status, description=:description WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $this->brand = htmlspecialchars(strip_tags($this->brand));
        $this->model = htmlspecialchars(strip_tags($this->model));
        $this->year = htmlspecialchars(strip_tags($this->year));
        $this->type = htmlspecialchars(strip_tags($this->type));
        $this->mileage = htmlspecialchars(strip_tags($this->mileage));
        $this->fuel_type = htmlspecialchars(strip_tags($this->fuel_type));
        $this->seating_capacity = htmlspecialchars(strip_tags($this->seating_capacity));
        $this->price_per_day = htmlspecialchars(strip_tags($this->price_per_day));
        $this->availability_status = htmlspecialchars(strip_tags($this->availability_status));
        $this->description = htmlspecialchars(strip_tags($this->description));

        $stmt->bindParam(":brand", $this->brand);
        $stmt->bindParam(":model", $this->model);
        $stmt->bindParam(":year", $this->year);
        $stmt->bindParam(":type", $this->type);
        $stmt->bindParam(":mileage", $this->mileage);
        $stmt->bindParam(":fuel_type", $this->fuel_type);
        $stmt->bindParam(":seating_capacity", $this->seating_capacity);
        $stmt->bindParam(":price_per_day", $this->price_per_day);
        $stmt->bindParam(":availability_status", $this->availability_status);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function getAvailableCars($start_date, $end_date) {
        $query = "SELECT c.*, 
                  (SELECT image_path FROM car_images ci WHERE ci.car_id = c.id ORDER BY ci.is_primary DESC, ci.id DESC LIMIT 1) as image_path 
                  FROM " . $this->table_name . " c WHERE c.availability_status = 'available' AND c.id NOT IN (
            SELECT b.car_id FROM bookings b WHERE b.status IN ('confirmed', 'pending') AND (
                (b.start_date <= :start_date AND b.end_date >= :start_date) OR
                (b.start_date <= :end_date AND b.end_date >= :end_date) OR
                (b.start_date >= :start_date AND b.end_date <= :end_date)
            )
        )";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":start_date", $start_date);
        $stmt->bindParam(":end_date", $end_date);
        $stmt->execute();

        return $stmt;
    }

    public function getFilteredCars($filters) {
        $query = "SELECT c.*, 
                  (SELECT image_path FROM car_images ci WHERE ci.car_id = c.id ORDER BY ci.is_primary DESC, ci.id DESC LIMIT 1) as image_path 
                  FROM " . $this->table_name . " c WHERE availability_status = 'available'";

        $params = array();

        if (!empty($filters['type'])) {
            $query .= " AND type = :type";
            $params[':type'] = $filters['type'];
        }

        if (!empty($filters['brand'])) {
            $query .= " AND brand = :brand";
            $params[':brand'] = $filters['brand'];
        }

        if (!empty($filters['min_price'])) {
            $query .= " AND price_per_day >= :min_price";
            $params[':min_price'] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $query .= " AND price_per_day <= :max_price";
            $params[':max_price'] = $filters['max_price'];
        }

        $stmt = $this->conn->prepare($query);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->execute();
        return $stmt;
    }
}
?>
