<?php
include 'includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'agent') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $prop_id = $conn->real_escape_string($_GET['id']);
    $new_status = $conn->real_escape_string($_GET['status']);
    $user_id = $_SESSION['user_id'];

    // Verify ownership
    $check = $conn->query("SELECT id FROM properties WHERE id='$prop_id' AND user_id='$user_id'");
    
    if ($check->num_rows > 0) {
        $allowed_statuses = ['available', 'sold', 'rented'];
        if (in_array($new_status, $allowed_statuses)) {
            $conn->query("UPDATE properties SET status='$new_status' WHERE id='$prop_id'");
        }
    }
}

header("Location: agent_dashboard.php?tab=properties");
exit();
?>
