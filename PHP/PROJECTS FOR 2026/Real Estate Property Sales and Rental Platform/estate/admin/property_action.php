<?php
include '../includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $conn->real_escape_string($_GET['id']);
    $action = $_GET['action'];
    
    if ($action == 'approve') {
        $conn->query("UPDATE properties SET status='available' WHERE id='$id'");
    } elseif ($action == 'reject') {
        $conn->query("UPDATE properties SET status='rejected' WHERE id='$id'");
    }
}

header("Location: dashboard.php");
exit();
?>
