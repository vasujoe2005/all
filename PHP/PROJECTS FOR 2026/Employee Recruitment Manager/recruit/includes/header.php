<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base_url = '/2025/recruit';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Recruitment Manager</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header class="glass-header">
        <div class="container navbar">
            <a href="<?php echo $base_url; ?>/" class="nav-brand" style="text-decoration: none; font-size: 1.5rem; font-weight: 800; color: var(--primary);">
                <i class="fa-solid fa-briefcase"></i> Employee Recruitment <span style="color: var(--text-main);">Manager</span>
            </a>
            
            <nav>
                <ul class="nav-links">
                    <li><a href="<?php echo $base_url; ?>/" class="nav-link">Home</a></li>
                    <li><a href="<?php echo $base_url; ?>/jobs.php" class="nav-link">Browse Jobs</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if($_SESSION['role'] === 'admin'): ?>
                            <li><a href="<?php echo $base_url; ?>/admin/dashboard.php" class="nav-link">Admin Dashboard</a></li>
                        <?php else: ?>
                            <li><a href="<?php echo $base_url; ?>/candidate/dashboard.php" class="nav-link">My Dashboard</a></li>
                        <?php endif; ?>
                        <li><a href="<?php echo $base_url; ?>/logout.php" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Logout</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo $base_url; ?>/login.php" class="nav-link">Login</a></li>
                        <li><a href="<?php echo $base_url; ?>/register.php" class="btn btn-primary" style="padding: 0.5rem 1rem;">Get Started</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main style="min-height: 80vh;">
