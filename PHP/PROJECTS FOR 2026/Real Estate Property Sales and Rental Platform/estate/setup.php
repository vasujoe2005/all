<?php
include 'includes/db_connect.php';

$sql_files = ['database.sql', 'update_schema.sql', 'schema_bookings.sql'];

foreach ($sql_files as $file) {
    if (file_exists('../' . $file)) { // Assuming setup.php is in admin or root? I'll put it in root
        $sql = file_get_contents('../' . $file);
    } elseif (file_exists($file)) {
        $sql = file_get_contents($file);
    } else {
        echo "File $file not found.<br>";
        continue;
    }

    // Explode by ; to get individual queries
    $queries = explode(';', $sql);
    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            if ($conn->query($query) === TRUE) {
                // Success
            } else {
                echo "Error executing query: " . $conn->error . "<br>";
            }
        }
    }
    echo "Executed $file<br>";
}
echo "Setup Complete.";
?>
