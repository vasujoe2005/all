<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection without database
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS political_portal_tvk";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db("political_portal_tvk");

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) DEFAULT 'user',
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Users table created successfully<br>";
} else {
    echo "Error creating users table: " . $conn->error . "<br>";
}

// Create memberships table
$sql = "CREATE TABLE IF NOT EXISTS memberships (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    membership_id VARCHAR(10) UNIQUE,
    user_id INT(6) UNSIGNED,
    full_name VARCHAR(100) NOT NULL,
    father_name VARCHAR(100) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    dob DATE NOT NULL,
    blood_group VARCHAR(5),
    mobile VARCHAR(15) NOT NULL,
    email VARCHAR(50) NOT NULL,
    alt_phone VARCHAR(15),
    address TEXT NOT NULL,
    state VARCHAR(50) NOT NULL,
    district VARCHAR(50) NOT NULL,
    assembly_constituency VARCHAR(100) NOT NULL,
    parliament_constituency VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    ward VARCHAR(100) NOT NULL,
    voter_id VARCHAR(20) NOT NULL,
    aadhaar VARCHAR(12),
    marital_status VARCHAR(20) NOT NULL,
    occupation VARCHAR(50) NOT NULL,
    income_range VARCHAR(50),
    education VARCHAR(50) NOT NULL,
    category VARCHAR(10),
    membership_type VARCHAR(20) NOT NULL,
    party_wings TEXT,
    interests TEXT,
    booth_number VARCHAR(20) NOT NULL,
    polling_station VARCHAR(100) NOT NULL,
    declaration TINYINT(1) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    verified_by VARCHAR(50),
    verification_status VARCHAR(20) DEFAULT 'pending',
    reason_rejection TEXT,
    approval_date DATE,
    role VARCHAR(100),
    assigned_district VARCHAR(50),
    assigned_constituency VARCHAR(100),
    assigned_city VARCHAR(100),
    assigned_union VARCHAR(100),
    assigned_town VARCHAR(100),
    assigned_village VARCHAR(100),
    assigned_ward VARCHAR(100),
    assigned_area VARCHAR(100),
    assigned_zone VARCHAR(100),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";

if ($conn->query($sql) === TRUE) {
    echo "Memberships table created successfully<br>";
} else {
    echo "Error creating memberships table: " . $conn->error . "<br>";
}

// Insert admin user
$admin_password = password_hash('admin123', PASSWORD_DEFAULT);
$sql = "INSERT IGNORE INTO users (username, phone, password, role) VALUES ('admin', '0000000000', '$admin_password', 'admin')";

if ($conn->query($sql) === TRUE) {
    echo "Admin user inserted successfully<br>";
} else {
    echo "Error inserting admin user: " . $conn->error . "<br>";
}

$conn->close();
echo "Setup complete!";
?>
