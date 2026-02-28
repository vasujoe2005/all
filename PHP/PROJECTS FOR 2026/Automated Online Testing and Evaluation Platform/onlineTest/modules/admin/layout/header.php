<?php
// Ensure user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: /2025/cbt/index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | CBT Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/2025/cbt/assets/css/style.css">
    <style>
        .admin-layout {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            background: var(--bg-card);
            border-right: 1px solid var(--border);
            padding: 2rem 1.5rem;
        }
        .main-content {
            padding: 2rem;
            overflow-y: auto;
        }
        .nav-link {
            display: block;
            padding: 0.8rem 1rem;
            color: var(--text-muted);
            border-radius: 8px;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        .nav-link:hover, .nav-link.active {
            background: hsla(250, 70%, 60%, 0.1);
            color: var(--primary);
        }
        .nav-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 2rem;
            display: block;
        }
    </style>
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar">
        <a href="/2025/cbt/modules/admin/dashboard.php" class="nav-brand">Online Testing Platform</a>
        <nav>
            <a href="/2025/cbt/modules/admin/dashboard.php" class="nav-link">Dashboard</a>
            <a href="/2025/cbt/modules/admin/exams.php" class="nav-link">Manage Exams</a>
            <a href="/2025/cbt/modules/admin/students.php" class="nav-link">Students</a>
            <a href="/2025/cbt/modules/admin/results.php" class="nav-link">Results</a>
            <a href="/2025/cbt/logout.php" class="nav-link" style="color: #ff6b6b; margin-top: 2rem;">Logout</a>
        </nav>
    </aside>
    <main class="main-content">
