<?php
include 'includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ensure the user actually owns the property associated with this booking?
// For simplicity, we just check if the current user is the owner of the property for this booking.

if (isset($_GET['id']) && isset($_GET['status'])) {
    $booking_id = $conn->real_escape_string($_GET['id']);
    $status = $conn->real_escape_string($_GET['status']); // confirmed or rejected
    $user_id = $_SESSION['user_id'];

    // Verify ownership
    $check_sql = "SELECT b.id FROM bookings b 
                  JOIN properties p ON b.property_id = p.id 
                  WHERE b.id = '$booking_id' AND p.user_id = '$user_id'";
    
    $check = $conn->query($check_sql);
    
    if ($check->num_rows > 0) {
        $allowed_status = ['confirmed', 'rejected'];
        if (in_array($status, $allowed_status)) {
            $update_sql = "UPDATE bookings SET status = '$status' WHERE id = '$booking_id'";
            $conn->query($update_sql);
        }
    }
}

header("Location: agent_dashboard.php?tab=bookings");
exit();
?>
