<?php
include 'includes/db_connect.php';

$sql = "ALTER TABLE inquiries ADD COLUMN reply TEXT NULL";

if ($conn->query($sql) === TRUE) {
    echo "Table inquiries updated successfully";
} else {
    echo "Error updating table: " . $conn->error;
}
?>
