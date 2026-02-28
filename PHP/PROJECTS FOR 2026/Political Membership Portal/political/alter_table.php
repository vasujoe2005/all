<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "political_portal_tvk";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Alter table to add missing columns if they don't exist
$sql = "ALTER TABLE memberships 
        ADD COLUMN IF NOT EXISTS membership_id VARCHAR(50),
        ADD COLUMN IF NOT EXISTS verification_status VARCHAR(20) DEFAULT 'pending',
        ADD COLUMN IF NOT EXISTS verified_by VARCHAR(50),
        ADD COLUMN IF NOT EXISTS approval_date DATE,
        ADD COLUMN IF NOT EXISTS role VARCHAR(100),
        ADD COLUMN IF NOT EXISTS assigned_district VARCHAR(50),
        ADD COLUMN IF NOT EXISTS assigned_constituency VARCHAR(100),
        ADD COLUMN IF NOT EXISTS assigned_city VARCHAR(100),
        ADD COLUMN IF NOT EXISTS assigned_union VARCHAR(100),
        ADD COLUMN IF NOT EXISTS assigned_town VARCHAR(100),
        ADD COLUMN IF NOT EXISTS assigned_village VARCHAR(100),
        ADD COLUMN IF NOT EXISTS assigned_ward VARCHAR(100),
        ADD COLUMN IF NOT EXISTS assigned_area VARCHAR(100),
        ADD COLUMN IF NOT EXISTS assigned_zone VARCHAR(100)";

if ($conn->query($sql) === TRUE) {
    echo "Table altered successfully<br>";
} else {
    echo "Error altering table: " . $conn->error . "<br>";
}

$conn->close();
echo "Alter complete!";
?>
