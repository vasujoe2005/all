<?php
$host = 'localhost';
$username = "root";
$password = "";
$database = 'loan_management_system';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function for secure database queries
function executeQuery($conn, $query, $types = null, $params = null) {
    $stmt = $conn->prepare($query);
    
    if ($types && $params) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    return $stmt;
}
?>