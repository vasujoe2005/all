<?php
include 'includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== 'user') {
    // Only users can book
    header("Location: properties.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $property_id = $_POST['property_id'];
    $visit_date = $_POST['visit_date'];
    
    // Simple validation
    if(strtotime($visit_date) < time()) {
         // Error: Date in past (simple check)
         // For now just redirect back
    }

    $sql = "INSERT INTO bookings (property_id, user_id, visit_date) VALUES ('$property_id', '$user_id', '$visit_date')";
    
    if($conn->query($sql)) {
        // Success
         header("Location: property_detail.php?id=$property_id&booked=success");
    } else {
         header("Location: property_detail.php?id=$property_id&booked=error");
    }
}
?>
