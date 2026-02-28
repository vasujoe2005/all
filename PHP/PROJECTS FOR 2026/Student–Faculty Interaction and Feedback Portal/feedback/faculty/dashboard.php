<?php
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php';
requireRole('faculty');

$user_id = $_SESSION['user_id'];

// Get Stats
// Queries addressed to this faculty
$sql_pending = "SELECT COUNT(*) as count FROM queries WHERE faculty_id = $user_id AND status = 'pending'";
$pending_count = $conn->query($sql_pending)->fetch_assoc()['count'];

$sql_total = "SELECT COUNT(*) as count FROM queries WHERE faculty_id = $user_id";
$total_queries = $conn->query($sql_total)->fetch_assoc()['count'];

$sql_feed = "SELECT COUNT(*) as count FROM feedback WHERE faculty_id = $user_id";
$feedback_count = $conn->query($sql_feed)->fetch_assoc()['count'];

// Calculate average rating
$sql_rating = "SELECT AVG(rating) as avg_rating FROM feedback WHERE faculty_id = $user_id";
$result_rating = $conn->query($sql_rating)->fetch_assoc();
$avg_rating = $result_rating['avg_rating'] ? number_format($result_rating['avg_rating'], 1) : 'N/A';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/faculty_nav.php'; ?>

    <div class="container">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Manage your student interactions and review feedback.</p>

        <div class="dashboard-grid">
            <div class="stat-card">
                <h3>Pending Queries</h3>
                <p style="font-size: 2rem; font-weight: bold; margin-top: 0.5rem; color: #fbbf24;"><?php echo $pending_count; ?></p>
            </div>
            <div class="stat-card" style="border-left-color: var(--secondary);">
                <h3>Total Queries</h3>
                <p style="font-size: 2rem; font-weight: bold; margin-top: 0.5rem; color: var(--secondary);"><?php echo $total_queries; ?></p>
            </div>
            <div class="stat-card" style="border-left-color: var(--accent);">
                <h3>Feedback Received</h3>
                <p style="font-size: 2rem; font-weight: bold; margin-top: 0.5rem; color: var(--accent);"><?php echo $feedback_count; ?></p>
            </div>
            <div class="stat-card" style="border-left-color: var(--success);">
                <h3>Avg Rating</h3>
                <p style="font-size: 2rem; font-weight: bold; margin-top: 0.5rem; color: var(--success);"><?php echo $avg_rating; ?> <span style="font-size: 1rem; color: #f59e0b;">★</span></p>
            </div>
        </div>
    </div>
</body>
</html>
