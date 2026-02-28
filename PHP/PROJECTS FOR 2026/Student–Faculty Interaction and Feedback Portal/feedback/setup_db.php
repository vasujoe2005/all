<?php
include 'includes/db_connect.php';

$sql = file_get_contents('database.sql');

// Remove comments to avoid issues with multi_query
$lines = explode("\n", $sql);
$clean_sql = "";
foreach ($lines as $line) {
    if (substr(trim($line), 0, 2) == '--' || trim($line) == '') continue;
    $clean_sql .= $line;
}

if ($conn->multi_query($sql)) {
    do {
        /* store first result set */
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->next_result());
    echo "Database setup successfully!";
} else {
    echo "Error setting up database: " . $conn->error;
}
?>
