<?php
// Database connection settings for the Sports Store
$host = 'localhost';
$db = 'sports_store'; // Changed from phone_store to sports_store
$user = 'root'; // Change as needed
$pass = ''; // Change as needed

try {
    // Create a new PDO instance for database connection
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Handle connection errors
    echo "Connection failed: " . $e->getMessage();
}
?>