<?php
require_once 'config.php';
require_once 'database.php';

function execute($conn, $sql, $msg) {
    if (mysqli_query($conn, $sql)) {
        echo "<div style='color:green'>$msg... OK</div>";
    } else {
        echo "<div style='color:red'>$msg... Error: " . mysqli_error($conn) . "</div>";
    }
}

// 1. Create Tables
execute($conn, "CREATE TABLE IF NOT EXISTS departments (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL UNIQUE)", "Departments Table");
execute($conn, "CREATE TABLE IF NOT EXISTS semesters (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50) NOT NULL UNIQUE)", "Semesters Table");
execute($conn, "CREATE TABLE IF NOT EXISTS staffs (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(100) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, designation VARCHAR(100))", "Staffs Table");
execute($conn, "CREATE TABLE IF NOT EXISTS classrooms (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50) NOT NULL, type ENUM('Classroom', 'Lab') NOT NULL)", "Classrooms Table");
execute($conn, "CREATE TABLE IF NOT EXISTS subjects (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, code VARCHAR(20) NOT NULL UNIQUE, department_id INT, semester_id INT, lectures_per_week INT DEFAULT 4, FOREIGN KEY (department_id) REFERENCES departments(id), FOREIGN KEY (semester_id) REFERENCES semesters(id))", "Subjects Table");
execute($conn, "CREATE TABLE IF NOT EXISTS days (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(20) NOT NULL UNIQUE)", "Days Table");
execute($conn, "CREATE TABLE IF NOT EXISTS timeslots (id INT AUTO_INCREMENT PRIMARY KEY, time_range VARCHAR(50) NOT NULL UNIQUE, start_time TIME, end_time TIME, category ENUM('Lecture', 'Break') DEFAULT 'Lecture')", "Timeslots Table");
execute($conn, "CREATE TABLE IF NOT EXISTS subject_staff (id INT AUTO_INCREMENT PRIMARY KEY, subject_id INT, staff_id INT, FOREIGN KEY (subject_id) REFERENCES subjects(id), FOREIGN KEY (staff_id) REFERENCES staffs(id))", "Subject_Staff Table");
execute($conn, "CREATE TABLE IF NOT EXISTS batches (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50) NOT NULL, semester_id INT, FOREIGN KEY (semester_id) REFERENCES semesters(id))", "Batches Table");
execute($conn, "CREATE TABLE IF NOT EXISTS timetable (id INT AUTO_INCREMENT PRIMARY KEY, department_id INT, semester_id INT, day_id INT, timeslot_id INT, subject_id INT, staff_id INT, classroom_id INT, batch_id INT NULL, type ENUM('Lecture', 'Practical') NOT NULL, FOREIGN KEY (department_id) REFERENCES departments(id), FOREIGN KEY (semester_id) REFERENCES semesters(id), FOREIGN KEY (day_id) REFERENCES days(id), FOREIGN KEY (timeslot_id) REFERENCES timeslots(id), FOREIGN KEY (subject_id) REFERENCES subjects(id), FOREIGN KEY (staff_id) REFERENCES staffs(id), FOREIGN KEY (classroom_id) REFERENCES classrooms(id))", "Timetable Table");

// 2. Seed Admin
$email = 'admin@gmail.com';
$pass = password_hash('123', PASSWORD_DEFAULT);
$check = mysqli_query($conn, "SELECT id FROM staffs WHERE email='$email'");
if (mysqli_num_rows($check) == 0) {
    execute($conn, "INSERT INTO staffs (name, email, password, designation) VALUES ('Admin', '$email', '$pass', 'Admin')", "Seeding Admin admin@gmail.com");
} else {
    execute($conn, "UPDATE staffs SET password='$pass' WHERE email='$email'", "Updating Admin Password");
}

// 3. Seed Days (Correct Order)
execute($conn, "SET FOREIGN_KEY_CHECKS = 0", "Disabling FK Checks");
execute($conn, "TRUNCATE TABLE days", "Clearing days");
execute($conn, "SET FOREIGN_KEY_CHECKS = 1", "Enabling FK Checks");
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
foreach ($days as $day) {
    mysqli_query($conn, "INSERT INTO days (name) VALUES ('$day')");
}
echo "Days Seeded.<br>";

// 4. Seed Timeslots (Requested Order)
execute($conn, "SET FOREIGN_KEY_CHECKS = 0", "Disabling FK Checks");
execute($conn, "TRUNCATE TABLE timeslots", "Clearing timeslots");
execute($conn, "SET FOREIGN_KEY_CHECKS = 1", "Enabling FK Checks");

$slots = [
    ['09:00 - 10:00', '09:00:00', '10:00:00', 'Lecture'],
    ['10:00 - 11:00', '10:00:00', '11:00:00', 'Lecture'],
    ['11:00 - 11:15', '11:00:00', '11:15:00', 'Break'],
    ['11:15 - 12:15', '11:15:00', '12:15:00', 'Lecture'],
    ['12:15 - 01:15', '12:15:00', '13:15:00', 'Lecture'],
    ['01:15 - 02:00', '13:15:00', '14:00:00', 'Break'], // Lunch
    ['02:00 - 03:00', '14:00:00', '15:00:00', 'Lecture'],
    ['03:00 - 04:00', '15:00:00', '16:00:00', 'Lecture'],
    ['04:00 - 04:15', '16:00:00', '16:15:00', 'Break'],
    ['04:15 - 05:15', '16:15:00', '17:15:00', 'Lecture']
];

foreach ($slots as $s) {
    mysqli_query($conn, "INSERT INTO timeslots (time_range, start_time, end_time, category) VALUES ('{$s[0]}', '{$s[1]}', '{$s[2]}', '{$s[3]}')");
}
echo "Timeslots Seeded.<br>";

echo "<br><b>Database 'timetable' initialized with requested Admin user.</b> <a href='index.php'>Go to Login</a>";
?>
