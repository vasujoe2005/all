<?php
require_once 'database.php';

function execute($conn, $sql, $msg) {
    if (mysqli_query($conn, $sql)) {
        echo "<div style='color:green'>$msg... OK</div>";
    } else {
        echo "<div style='color:red'>$msg... Error: " . mysqli_error($conn) . "</div>";
    }
}

// Reset Days Table
execute($conn, "SET FOREIGN_KEY_CHECKS = 0", "Disabling FK Checks");
execute($conn, "TRUNCATE TABLE days", "Clearing days table");
execute($conn, "SET FOREIGN_KEY_CHECKS = 1", "Enabling FK Checks");

$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

foreach ($days as $day) {
    execute($conn, "INSERT INTO days (name) VALUES ('$day')", "Added $day");
}

echo "<br><b>Days Order Reset.</b> <a href='index.php'>Go Home</a>";
?>
