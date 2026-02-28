<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch user details
$user_id = $_SESSION['user_id'];
$user_query = "SELECT name, phone FROM users WHERE user_id = $user_id";
$user_result = $conn->query($user_query);
$user = $user_result->fetch_assoc();

$success = false;
$message = "";
$total_cost = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $train_id = $conn->real_escape_string($_POST['train_id']);
    $class_type = $conn->real_escape_string($_POST['class_type']);
    $travel_date = $conn->real_escape_string($_POST['travel_date']);
    $seats_to_book = (int)$_POST['seats_to_book'];
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Check if seats are still available
        $sql = "SELECT s.total_seats, 
                COALESCE(SUM(b.seats_booked), 0) as booked_seats,
                (s.total_seats - COALESCE(SUM(b.seats_booked), 0)) AS available_seats
                FROM seats s
                LEFT JOIN bookings b ON s.train_id = b.train_id 
                    AND b.travel_date = '$travel_date'
                    AND b.class_type = s.class_type
                WHERE s.train_id = $train_id 
                AND s.class_type = '$class_type'
                GROUP BY s.train_id, s.class_type, s.total_seats";
        
        $result = $conn->query($sql);
        
        if (!$result) {
            throw new Exception("Error checking seat availability: " . $conn->error);
        }
        
        $row = $result->fetch_assoc();
        $available_seats = $row['available_seats'];
        
        if ($available_seats >= $seats_to_book) {
            // Fetch the price per ticket
            $sql = "SELECT price 
                    FROM ticket_prices
                    WHERE train_id = $train_id
                    AND class_type = '$class_type'";
            $result = $conn->query($sql);
            
            if (!$result) {
                throw new Exception("Error fetching ticket price: " . $conn->error);
            }
            
            $price_row = $result->fetch_assoc();
            $price_per_ticket = $price_row['price'];
            
            // Book the seats
            $total_amount = $seats_to_book * $price_per_ticket;
            $sql = "INSERT INTO bookings (train_id, travel_date, class_type, seats_booked, user_id, total_amount)
                    VALUES ($train_id, '$travel_date', '$class_type', $seats_to_book, $user_id, $total_amount)";
            
            if ($conn->query($sql)) {
                $conn->commit();
                $total_cost = $total_amount;
                $message = "Booking confirmed!";
                $success = true;
            } else {
                throw new Exception("Booking failed: " . $conn->error);
            }
        } else {
            throw new Exception("Not enough seats available. Only $available_seats seats left.");
        }
    } catch (Exception $e) {
        $conn->rollback();
        $message = "Error: " . $e->getMessage();
        $success = false;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="alert <?php echo $success ? 'alert-success' : 'alert-danger'; ?>">
            <?php echo $message; ?>
        </div>
        
        <?php if ($success): ?>
            <div class="card">
                <div class="card-header">
                    <h4>Booking Details</h4>
                </div>
                <div class="card-body">
                    <p><strong>User Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                    <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                    <p><strong>Class of Seat:</strong> <?php echo ucfirst(htmlspecialchars($class_type)); ?></p>
                    <p><strong>Number of Tickets:</strong> <?php echo htmlspecialchars($seats_to_book); ?></p>
                    <p><strong>Total Cost:</strong> ₹<?php echo number_format($total_cost, 2); ?></p>
                    <p><strong>Travel Date:</strong> <?php echo date('F j, Y', strtotime($travel_date)); ?></p>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="mt-4">
            <a href="index.php" class="btn btn-primary">Back to Search</a>
            <?php if ($success): ?>
                <a href="booking_history.php" class="btn btn-info">View All Bookings</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>