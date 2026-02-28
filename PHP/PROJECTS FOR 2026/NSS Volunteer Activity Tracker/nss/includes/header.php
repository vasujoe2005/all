<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NSS Volunteer Activity Tracker</title>
    <link rel="stylesheet" href="/2025/nss/assets/style.css">
    <!-- Using Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php if (isset($_SESSION['user_id'])): ?>
    <header class="main-header">
        <div class="container">
            <a href="#" class="logo">NSS Tracker</a>
            <nav class="nav-links">
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="/2025/nss/admin/dashboard.php">Dashboard</a>
                    <a href="/2025/nss/admin/manage_events.php">Events</a>
                    <a href="/2025/nss/admin/manage_requests.php">Requests</a>
                    <a href="/2025/nss/admin/manage_volunteers.php">Volunteers</a>
                <?php else: ?>
                    <a href="/2025/nss/volunteer/dashboard.php">Dashboard</a>
                    <a href="/2025/nss/volunteer/events.php">Events</a>
                    <a href="/2025/nss/volunteer/my_requests.php">My Requests</a>
                    <a href="/2025/nss/volunteer/submit_report.php">Submit Report</a>
                <?php endif; ?>
                <a href="/2025/nss/auth/logout.php" class="btn btn-sm" style="background: rgba(255,255,255,0.2); padding: 0.5rem 1rem;">Logout</a>
            </nav>
        </div>
    </header>
    <?php endif; ?>
    <div class="main-content">
