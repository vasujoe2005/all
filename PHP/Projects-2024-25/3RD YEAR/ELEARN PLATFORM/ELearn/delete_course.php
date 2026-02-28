<?php
session_start();
include 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'educator') {
    header("Location: login.php"); // Redirect to login if not logged in
    exit;
}

// Check if a course_id is provided
if (!isset($_GET['course_id'])) {
    header('Location: index.php'); // Redirect to index if no course ID is provided
    exit();
}

// Fetch course ID
$course_id = $_GET['course_id'];

// Check if the course exists before deleting
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    header('Location: index.php'); // Redirect if course not found
    exit();
}

// Delete the course from the database
$stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
$stmt->execute([$course_id]);

// Set success message
$success_message = "Course deleted successfully!";

// Output the success message in a script
echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Course Deleted</title>
    <script>
        alert('$success_message');
        window.location.href = 'staff_dashboard.php'; // Redirect to staff dashboard
    </script>
</head>
<body>
</body>
</html>";
exit;
?>