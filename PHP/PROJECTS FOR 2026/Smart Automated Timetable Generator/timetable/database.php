<?php
// database.php
require_once 'config.php';

function db_connect() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    // Create DB if not exists
    $db_selected = mysqli_select_db($conn, DB_NAME);
    if (!$db_selected) {
        $sql = "CREATE DATABASE " . DB_NAME;
        if (mysqli_query($conn, $sql)) {
            mysqli_select_db($conn, DB_NAME);
        } else {
            die("Error creating database: " . mysqli_error($conn));
        }
    }
    
    return $conn;
}

$conn = db_connect();
?>
