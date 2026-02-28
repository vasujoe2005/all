<?php
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php';
requireRole('student');

$user_id = $_SESSION['user_id'];

// Get Stats
$sql_pending = "SELECT COUNT(*) as count FROM queries WHERE student_id = $user_id AND status = 'pending'";
$pending_count = $conn->query($sql_pending)->fetch_assoc()['count'];

$sql_answered = "SELECT COUNT(*) as count FROM queries WHERE student_id = $user_id AND status = 'answered'";
$answered_count = $conn->query($sql_answered)->fetch_assoc()['count'];

$sql_feedback = "SELECT COUNT(*) as count FROM feedback WHERE student_id = $user_id";
$feedback_count = $conn->query($sql_feedback)->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/student_nav.php'; ?>

    <div class="container">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Here is an overview of your academic interactions.</p>

        <div class="dashboard-grid">
            <div class="stat-card">
                <h3>Pending Queries</h3>
                <p style="font-size: 2rem; font-weight: bold; margin-top: 0.5rem; color: #fbbf24;"><?php echo $pending_count; ?></p>
            </div>
            <div class="stat-card" style="border-left-color: var(--success);">
                <h3>Answered Queries</h3>
                <p style="font-size: 2rem; font-weight: bold; margin-top: 0.5rem; color: #4ade80;"><?php echo $answered_count; ?></p>
            </div>
            <div class="stat-card" style="border-left-color: var(--primary);">
                <h3>Feedback Given</h3>
                <p style="font-size: 2rem; font-weight: bold; margin-top: 0.5rem; color: var(--primary);"><?php echo $feedback_count; ?></p>
            </div>
        </div>

    </div>
</body>
</html>
