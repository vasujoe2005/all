<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Smart Travel and Tour Booking Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-layout { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
        .sidebar { background: white; padding: 2rem; border-right: 1px solid #e2e8f0; }
        .sidebar-links li { margin-bottom: 0.5rem; }
        .sidebar-links a { display: block; padding: 0.75rem 1rem; color: #64748b; border-radius: 8px; transition: all 0.3s; }
        .sidebar-links a:hover, .sidebar-links a.active { background: #e0f2fe; color: var(--primary); }
        .main-content { padding: 2rem; background: #f8fafc; }
    </style>
</head>
<body>

<div class="admin-layout">
    <aside class="sidebar">
        <div class="logo" style="margin-bottom: 3rem;">
            <i class="fa-solid fa-plane-departure text-gradient"></i>
            <span class="text-gradient">AdminPanel</span>
        </div>
        
        <ul class="sidebar-links">
            <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
            <li><a href="packages.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'packages.php' ? 'active' : ''; ?>"><i class="fa-solid fa-box-open"></i> Packages</a></li>
            <li><a href="bookings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'bookings.php' ? 'active' : ''; ?>"><i class="fa-solid fa-calendar-check"></i> Bookings</a></li>
            <li><a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        </ul>
    </aside>
    <main class="main-content">
