<?php
// setup.php
require_once 'database.php';

function executeQuery($conn, $sql, $msg) {
    if (mysqli_query($conn, $sql)) {
        echo "$msg... OK<br>";
    } else {
        echo "$msg... Error: " . mysqli_error($conn) . "<br>";
    }
}

// 1. Departments
executeQuery($conn, "CREATE TABLE IF NOT EXISTS departments (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL UNIQUE)", "Departments Table");

// 2. Semesters
executeQuery($conn, "CREATE TABLE IF NOT EXISTS semesters (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50) NOT NULL UNIQUE)", "Semesters Table");

// 3. Staffs
executeQuery($conn, "CREATE TABLE IF NOT EXISTS staffs (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(100) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, designation VARCHAR(100))", "Staffs Table");

// 4. Classrooms/Labs
executeQuery($conn, "CREATE TABLE IF NOT EXISTS classrooms (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50) NOT NULL, type ENUM('Classroom', 'Lab') NOT NULL)", "Classrooms Table");

// 5. Subjects
executeQuery($conn, "CREATE TABLE IF NOT EXISTS subjects (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, code VARCHAR(20) NOT NULL UNIQUE, department_id INT, semester_id INT, lectures_per_week INT DEFAULT 4, FOREIGN KEY (department_id) REFERENCES departments(id), FOREIGN KEY (semester_id) REFERENCES semesters(id))", "Subjects Table");

// 6. Days
executeQuery($conn, "CREATE TABLE IF NOT EXISTS days (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(20) NOT NULL UNIQUE)", "Days Table");

// 7. Timeslots
executeQuery($conn, "CREATE TABLE IF NOT EXISTS timeslots (id INT AUTO_INCREMENT PRIMARY KEY, time_range VARCHAR(50) NOT NULL UNIQUE, start_time TIME, end_time TIME, category ENUM('Lecture', 'Break') DEFAULT 'Lecture')", "Timeslots Table");

// 8. Subject_Staff Mapping
executeQuery($conn, "CREATE TABLE IF NOT EXISTS subject_staff (id INT AUTO_INCREMENT PRIMARY KEY, subject_id INT, staff_id INT, FOREIGN KEY (subject_id) REFERENCES subjects(id), FOREIGN KEY (staff_id) REFERENCES staffs(id))", "Subject_Staff Table");

// 9. Batches (for practicals)
executeQuery($conn, "CREATE TABLE IF NOT EXISTS batches (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50) NOT NULL, semester_id INT, FOREIGN KEY (semester_id) REFERENCES semesters(id))", "Batches Table");

// 10. Timetable (Main)
executeQuery($conn, "CREATE TABLE IF NOT EXISTS timetable (id INT AUTO_INCREMENT PRIMARY KEY, department_id INT, semester_id INT, day_id INT, timeslot_id INT, subject_id INT, staff_id INT, classroom_id INT, batch_id INT NULL, type ENUM('Lecture', 'Practical') NOT NULL, FOREIGN KEY (department_id) REFERENCES departments(id), FOREIGN KEY (semester_id) REFERENCES semesters(id), FOREIGN KEY (day_id) REFERENCES days(id), FOREIGN KEY (timeslot_id) REFERENCES timeslots(id), FOREIGN KEY (subject_id) REFERENCES subjects(id), FOREIGN KEY (staff_id) REFERENCES staffs(id), FOREIGN KEY (classroom_id) REFERENCES classrooms(id))", "Timetable Table");

// Seed Admin
$admin_email = 'admin@gmail.com';
$admin_pass = password_hash('123', PASSWORD_DEFAULT);
if (mysqli_num_rows(mysqli_query($conn, "SELECT * FROM staffs WHERE email='$admin_email'")) == 0) {
    mysqli_query($conn, "INSERT INTO staffs (name, email, password, designation) VALUES ('Administrator', '$admin_email', '$admin_pass', 'Admin')");
}

// Seed Days
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
foreach ($days as $day) {
    if (mysqli_num_rows(mysqli_query($conn, "SELECT * FROM days WHERE name='$day'")) == 0) {
        mysqli_query($conn, "INSERT INTO days (name) VALUES ('$day')");
    }
}

// Seed Timeslots (Black/Grey 8-period format)
$slots = [
    ['09:00 - 10:00', '09:00:00', '10:00:00', 'Lecture'],
    ['10:00 - 11:00', '10:00:00', '11:00:00', 'Lecture'],
    ['11:00 - 11:15', '11:00:00', '11:15:00', 'Break'],
    ['11:15 - 12:15', '11:15:00', '12:15:00', 'Lecture'],
    ['12:15 - 01:15', '12:15:00', '13:15:00', 'Lecture'],
    ['01:15 - 02:00', '13:15:00', '14:00:00', 'Break'],
    ['02:00 - 03:00', '14:00:00', '15:00:00', 'Lecture'],
    ['03:00 - 04:00', '15:00:00', '16:00:00', 'Lecture'],
    ['04:00 - 04:15', '16:00:00', '16:15:00', 'Break'],
    ['04:15 - 05:15', '16:15:00', '17:15:00', 'Lecture']
];
foreach ($slots as $s) {
    $tr = $s[0];
    if (mysqli_num_rows(mysqli_query($conn, "SELECT * FROM timeslots WHERE time_range='$tr'")) == 0) {
        mysqli_query($conn, "INSERT INTO timeslots (time_range, start_time, end_time, category) VALUES ('$tr', '{$s[1]}', '{$s[2]}', '{$s[3]}')");
    }
}

echo "Database Setup Complete. <a href='index.php'>Go to Home</a>";
?>
