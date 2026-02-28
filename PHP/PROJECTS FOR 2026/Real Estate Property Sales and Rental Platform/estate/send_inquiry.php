<?php
include 'includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== 'user') {
    // Only users can inquire
    header("Location: properties.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $property_id = $_POST['property_id'];
    $message = trim($_POST['message']);

    if (empty($message)) {
        header("Location: property_detail.php?id=$property_id&msg=empty");
        exit();
    }

    $property_id = $conn->real_escape_string($property_id);
    $message = $conn->real_escape_string($message);

    $sql = "INSERT INTO inquiries (property_id, user_id, message) VALUES ('$property_id', '$user_id', '$message')";

    if ($conn->query($sql)) {
        header("Location: property_detail.php?id=$property_id&inquiry=success");
    } else {
        header("Location: property_detail.php?id=$property_id&inquiry=error");
    }
} else {
    header("Location: index.php");
}
?>
