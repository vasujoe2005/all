<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Travel and Tour Booking Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="navbar glass">
    <div class="container nav-container">
        <a href="index.php" class="logo">
            <i class="fa-solid fa-plane-departure text-gradient"></i>
            <span class="text-gradient">Smart Travel and Tour Booking Portal</span>
        </a>
        
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="packages.php">Packages</a></li>

            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="dashboard.php" class="btn btn-primary" style="padding: 0.5rem 1rem;">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Login</a></li>
                <li><a href="register.php" class="btn btn-primary" style="padding: 0.5rem 1rem;">Sign Up</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
