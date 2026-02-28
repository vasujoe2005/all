<?php
require_once 'includes/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $tour_id = $_POST['tour_id'];
    $travel_date = $_POST['travel_date'];
    $adults = $_POST['adults'];
    $children = $_POST['children'] ?? 0; // Assuming children might be added later or defaulted to 0
    
    // Fetch tour price
    $stmt = $pdo->prepare("SELECT price FROM tours WHERE id = ?");
    $stmt->execute([$tour_id]);
    $tour = $stmt->fetch();
    
    if ($tour) {
        $adult_price = $tour['price'];
        $child_price = $tour['child_price'] ?? ($adult_price * 0.5); // Fallback to 50% if not set, though DB default is 0 it should be set
        
        $total_price = ($adults * $adult_price) + ($children * $child_price);
        
        // Availability Check
        $capacity = $tour['capacity'] ?? 20; 
        
        $stmt = $pdo->prepare("SELECT SUM(adults + children) as booked FROM bookings WHERE tour_id = ? AND travel_date = ? AND status != 'cancelled'");
        $stmt->execute([$tour_id, $travel_date]);
        $result = $stmt->fetch();
        $booked_count = $result['booked'] ?? 0;
        
        $requested_seats = $adults + $children;
        
        if (($booked_count + $requested_seats) > $capacity) {
             $available = $capacity - $booked_count;
             echo "<script>alert('Sorry, only $available seats available for this date.'); window.location.href='package_details.php?id=$tour_id';</script>";
             exit;
        }
        
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, tour_id, travel_date, adults, children, total_price) VALUES (?, ?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$user_id, $tour_id, $travel_date, $adults, $children, $total_price])) {
            header("Location: dashboard.php?booking=success");
            exit;
        } else {
            echo "Error processing booking.";
        }
    } else {
        echo "Tour not found.";
    }
} else {
    header("Location: index.php");
    exit;
}
?>
