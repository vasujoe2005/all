<?php
session_start();
require 'db.php'; // Include your database connection file

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the user ID from the session
    $user_id = $_SESSION['user_id'];

    // Get form data and sanitize it
    $full_name = trim($_POST['full_name']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $aadhaar_number = trim($_POST['aadhaar_number']);
    $permanent_address = trim($_POST['permanent_address']);
    $course = trim($_POST['course']);
    $father_name = trim($_POST['father_name']);
    $mother_name = trim($_POST['mother_name']);
    $guardian_name = trim($_POST['guardian_name']);
    $father_phone = trim($_POST['father_phone']);
    $mother_phone = trim($_POST['mother_phone']);
    $guardian_phone = trim($_POST['guardian_phone']);
    $school_name = trim($_POST['school_name']);
    $school_address = trim($_POST['school_address']);
    $cutoff_percentage = $_POST['cutoff_percentage'];
    $marks_physics = $_POST['marks_physics'];
    $marks_chemistry = $_POST['marks_chemistry'];
    $marks_mathematics = $_POST['marks_mathematics'];
    $sslc_percentage = $_POST['sslc_percentage'];
    $hse_percentage = $_POST['hse_percentage'];
    $community = trim($_POST['community']);
    $nationality = trim($_POST['nationality']);
    $disability = trim($_POST['disability']);
    $admission_quota = $_POST['admission_quota'];
    $scholarship_availability = $_POST['scholarship_availability'];
    $scholarship_id = trim($_POST['scholarship_id']);
    $admission_type = $_POST['admission_type'];

    // Validate form data (basic validation)
    if (empty($full_name) || empty($dob) || empty($gender) || empty($phone) || empty($email) || empty($aadhaar_number) || empty($permanent_address) || empty($course) || empty($father_name) || empty($mother_name) || empty($father_phone) || empty($mother_phone) || empty($school_name) || empty($school_address) || empty($cutoff_percentage) || empty($marks_physics) || empty($marks_chemistry) || empty($marks_mathematics) || empty($sslc_percentage) || empty($hse_percentage) || empty($community) || empty($nationality) || empty($admission_quota) || empty($scholarship_availability)) {
        echo "<p>Please fill in all required fields.</p>";
        //exit();
    }

    // Prepare and execute the SQL statement to insert the application
    $stmt = $conn->prepare("INSERT INTO applications (user_id, full_name, dob, gender, phone, email, aadhaar_number, permanent_address, course, father_name, mother_name, guardian_name, father_phone, mother_phone, guardian_phone, school_name, school_address, cutoff_percentage, marks_physics, marks_chemistry, marks_mathematics, sslc_percentage, hse_percentage, community, nationality, disability, admission_quota, scholarship_availability, scholarship_id, admission_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?)");
    $stmt->bind_param("issssssssssssssddddddssssssssd", $user_id, $full_name, $dob, $gender, $phone, $email, $aadhaar_number, $permanent_address, $course, $father_name, $mother_name, $guardian_name, $father_phone, $mother_phone, $guardian_phone, $school_name, $school_address, $cutoff_percentage, $marks_physics, $marks_chemistry, $marks_mathematics, $sslc_percentage, $hse_percentage, $community, $nationality, $disability, $admission_quota, $scholarship_availability, $scholarship_id, $admission_type);

    if ($stmt->execute()) {
        // Update seat availability if the application is accepted
        if ($admission_type === 'Direct first year') {
            $stmt = $conn->prepare("UPDATE seat_allocations SET available_seats = available_seats - 1 WHERE course_id = (SELECT id FROM courses WHERE course_name = ?) AND admission_type = 'direct_first_year'");
            $stmt->bind_param("s", $course);
            $stmt->execute();
        } elseif ($admission_type === 'Lateral entry') {
            $stmt = $conn->prepare("UPDATE seat_allocations SET available_seats = available_seats - 1 WHERE course_id = (SELECT id FROM courses WHERE course_name = ?) AND admission_type = 'lateral_entry'");
            $stmt->bind_param("s", $course);
            $stmt->execute();
        }

    } else {
        echo "<p>Error submitting application: " . htmlspecialchars($stmt->error) . "</p>";
    }

    // Close the statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .message {
            text-align: center;
            margin: 20px;
            padding: 10px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: rgb(76, 112, 175);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
        }
        .back-link:hover {
            background: rgb(69, 84, 160);
        }
    </style>
</head>
<body>

<div class="message">
    <h1>Application Submitted</h1>
    <p>Your application has been submitted successfully!</p>
    <a class="back-link" href="dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>