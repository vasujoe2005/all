<?php
include 'includes/db_connect.php';

// Add is_anonymous column to feedback table
$conn->query("ALTER TABLE feedback ADD COLUMN is_anonymous BOOLEAN DEFAULT 0");

echo "Schema updated successfully";
?>
