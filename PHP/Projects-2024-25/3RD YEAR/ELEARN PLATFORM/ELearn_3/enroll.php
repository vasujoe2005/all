<?php
session_start();
include 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirect to login if not logged in
    exit();
}

// Check if a course_id is provided
if (!isset($_GET['course_id'])) {
    header('Location: index.php'); // Redirect to index if no course ID is provided
    exit();
}

// Fetch course ID
$course_id = $_GET['course_id'];

// Insert enrollment into the database
$stmt = $pdo->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
$stmt->execute([$_SESSION['user_id'], $course_id]);

// Redirect to view_course_contents.php with the course_id
header('Location: view_course_contents.php?course_id=' . $course_id . '&message=Successfully enrolled in the course!');
exit();