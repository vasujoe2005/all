<?php
include 'includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'agent') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inquiry_id = $conn->real_escape_string($_POST['inquiry_id']);
    $reply = $conn->real_escape_string(trim($_POST['reply']));
    $user_id = $_SESSION['user_id'];

    if(!empty($reply)) {
        // Verify ownership (Inquiry must belong to a property owned by this agent)
        $check = $conn->query("SELECT i.id FROM inquiries i 
                               JOIN properties p ON i.property_id = p.id 
                               WHERE i.id='$inquiry_id' AND p.user_id='$user_id'");

        if($check->num_rows > 0) {
            $conn->query("UPDATE inquiries SET reply='$reply' WHERE id='$inquiry_id'");
        }
    }
}

header("Location: agent_dashboard.php");
exit();
?>
