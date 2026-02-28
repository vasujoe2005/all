<?php
// config.php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'shift_management');

// Database connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}

// Helper functions
function getEmployees() {
    $conn = getDBConnection();
    $sql = "SELECT * FROM employees ORDER BY batch_number, name";
    $result = $conn->query($sql);
    $employees = [];
    while ($row = $result->fetch_assoc()) {
        $employees[] = $row;
    }
    $conn->close();
    return $employees;
}

function getShifts() {
    $conn = getDBConnection();
    $sql = "SELECT * FROM shifts";
    $result = $conn->query($sql);
    $shifts = [];
    while ($row = $result->fetch_assoc()) {
        $shifts[] = $row;
    }
    $conn->close();
    return $shifts;
}

function getSchedules($date = null) {
    $conn = getDBConnection();
    $sql = "SELECT s.*, e.name as employee_name, e.batch_number, 
            sh.shift_name, sh.start_time, sh.end_time 
            FROM schedules s 
            JOIN employees e ON s.employee_id = e.id 
            JOIN shifts sh ON s.shift_id = sh.id";
    
    if ($date) {
        $sql .= " WHERE s.schedule_date = ?";
    }
    
    $sql .= " ORDER BY s.schedule_date, sh.start_time";
    
    $stmt = $conn->prepare($sql);
    if ($date) {
        $stmt->bind_param("s", $date);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    $schedules = [];
    while ($row = $result->fetch_assoc()) {
        $schedules[] = $row;
    }
    $conn->close();
    return $schedules;
}

function addSchedule($employee_id, $shift_id, $date) {
    $conn = getDBConnection();
    $sql = "INSERT INTO schedules (employee_id, shift_id, schedule_date) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $employee_id, $shift_id, $date);
    $success = $stmt->execute();
    $conn->close();
    return $success;
}
?>