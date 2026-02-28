<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP password is empty
$db_name = 'student_faculty_portal';

// Set Timezone to India (matches user's +05:30)
date_default_timezone_set('Asia/Kolkata');

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $db_name";
if ($conn->query($sql) === TRUE) {
    $conn->select_db($db_name);
} else {
    die("Error creating database: " . $conn->error);
}

// Check tables
$checkTable = $conn->query("SHOW TABLES LIKE 'users'");
if($checkTable->num_rows == 0) {
    // If users table doesn't exist, we assume DB is empty and run the SQL file content
    // Note: Parsing SQL file in PHP is tricky, but for now we'll rely on the user manually importing or a simple script if needed.
    // Or we can just include the creation logic here for critical tables.
    // For this environment, I'll rely on the user importing database.sql or I can run the queries if I want to be 100% sure.
    // Let's just select the DB.
}
?>
