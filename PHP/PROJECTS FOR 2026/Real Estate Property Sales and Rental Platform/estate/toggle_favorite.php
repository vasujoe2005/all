<?php
include 'includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

if ($_SESSION['role'] !== 'user') {
    // Only users can delete/add favorites
    if(isset($_SERVER['HTTP_REFERER'])) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
    } else {
        header("Location: properties.php");
    }
    exit();
}

$user_id = $_SESSION['user_id'];
$prop_id = $conn->real_escape_string($_GET['id']);

$check = $conn->query("SELECT id FROM favorites WHERE user_id='$user_id' AND property_id='$prop_id'");

if ($check->num_rows > 0) {
    $conn->query("DELETE FROM favorites WHERE user_id='$user_id' AND property_id='$prop_id'");
} else {
    $conn->query("INSERT INTO favorites (user_id, property_id) VALUES ('$user_id', '$prop_id')");
}

if(isset($_SERVER['HTTP_REFERER'])) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
} else {
    header("Location: property_detail.php?id=$prop_id");
}
exit();
?>
