<?php
include 'includes/db_connect.php';

// Add attachment column to responses table if it doesn't exist
$sql = "SHOW COLUMNS FROM `responses` LIKE 'attachment'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    $alter_sql = "ALTER TABLE `responses` ADD `attachment` VARCHAR(255) DEFAULT NULL AFTER `response_text`";
    if ($conn->query($alter_sql) === TRUE) {
        echo "Table 'responses' updated successfully with 'attachment' column.";
    } else {
        echo "Error updating table: " . $conn->error;
    }
} else {
    echo "Column 'attachment' already exists.";
}
?>
