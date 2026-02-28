<?php
require_once 'database.php';

function execute($conn, $sql, $msg) {
    if (mysqli_query($conn, $sql)) {
        echo "<div style='color:green'>$msg... OK</div>";
    } else {
        echo "<div style='color:red'>$msg... Error: " . mysqli_error($conn) . "</div>";
    }
}

// Ensure category exists
$check = mysqli_query($conn, "SHOW COLUMNS FROM timeslots LIKE 'category'");
if (mysqli_num_rows($check) == 0) {
    execute($conn, "ALTER TABLE timeslots ADD COLUMN category ENUM('Lecture', 'Break') DEFAULT 'Lecture'", "Adding category to timeslots");
}

// Reset Timeslots
execute($conn, "SET FOREIGN_KEY_CHECKS = 0", "Disabling FK Checks");
execute($conn, "TRUNCATE TABLE timeslots", "Clearing old timeslots"); // Truncate resets ID to 1
execute($conn, "SET FOREIGN_KEY_CHECKS = 1", "Enabling FK Checks");

$slots = [
    // 1. 9:00 - 10:00 (Lecture)
    ['09:00 - 10:00', '09:00:00', '10:00:00', 'Lecture'],
    
    // 2. 10:00 - 11:00 (Lecture)
    ['10:00 - 11:00', '10:00:00', '11:00:00', 'Lecture'],
    
    // 3. 11:00 - 11:15 (Break)
    ['11:00 - 11:15', '11:00:00', '11:15:00', 'Break'],
    
    // 4. 11:15 - 12:15 (Lecture)
    ['11:15 - 12:15', '11:15:00', '12:15:00', 'Lecture'],
    
    // 5. 12:15 - 01:15 (Lecture)
    ['12:15 - 01:15', '12:15:00', '13:15:00', 'Lecture'],
    
    // 6. 01:15 - 02:00 (Lunch)
    ['01:15 - 02:00', '13:15:00', '14:00:00', 'Break'],
    
    // 7. 02:00 - 03:00 (Lecture)
    ['02:00 - 03:00', '14:00:00', '15:00:00', 'Lecture'],
    
    // 8. 03:00 - 04:00 (Lecture)
    ['03:00 - 04:00', '15:00:00', '16:00:00', 'Lecture'],
    
    // 9. 04:00 - 04:15 (Break)
    ['04:00 - 04:15', '16:00:00', '16:15:00', 'Break'],
    
    // 10. 04:15 - 05:15 (Lecture)
    ['04:15 - 05:15', '16:15:00', '17:15:00', 'Lecture']
];

foreach ($slots as $s) {
    $time_range = $s[0];
    $start = $s[1];
    $end = $s[2];
    $cat = $s[3];
    execute($conn, "INSERT INTO timeslots (time_range, start_time, end_time, category) VALUES ('$time_range', '$start', '$end', '$cat')", "Added Slot $time_range ($cat)");
}

// Clear timetable because Ids of timeslots changed
execute($conn, "DELETE FROM timetable", "Cleared existing timetable entries (Ids mismatch)");

echo "<br><b>Timeslots Updated Successfully.</b> <a href='index.php'>Go Home</a>";
?>
