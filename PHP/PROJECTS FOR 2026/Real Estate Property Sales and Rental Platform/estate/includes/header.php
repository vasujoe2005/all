<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Estate Property Sales and Rental Platform</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<header>
    <div class="container">
        <nav>
            <a href="index.php" class="logo" style="font-size: 1.2rem;">Real Estate Property Sales and Rental Platform</a>
            
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="properties.php">Properties</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($_SESSION['role'] == 'agent'): ?>
                        <a href="post_property.php">Post Property</a>
                    <?php endif; ?>
                    
                    <?php if($_SESSION['role'] == 'user'): ?>
                        <a href="user_dashboard.php">My Dashboard</a>
                    <?php endif; ?>
                    
                    <?php if($_SESSION['role'] == 'agent'): ?>
                        <a href="agent_dashboard.php">My Dashboard</a>
                    <?php endif; ?>

                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <a href="admin/dashboard.php">Admin Panel</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn btn-outline" style="padding: 8px 18px; font-size: 0.9rem;">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline" style="padding: 8px 18px; font-size: 0.9rem;">Login</a>
                    <a href="register.php" class="btn btn-primary" style="padding: 8px 18px; font-size: 0.9rem;">Sign Up</a>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>
