<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Voting Platform</title>
    <link rel="stylesheet" href="/2025/vote/assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <span>&#10004;</span> Digital Voting Platform
                </div>
                <div class="nav-links">
                    <a href="/2025/vote/index.php">Home</a>
                    <?php if (isAdmin()): ?>
                        <a href="/2025/vote/admin/dashboard.php">Dashboard</a>
                        <a href="/2025/vote/admin/elections.php">Elections</a>
                        <a href="/2025/vote/admin/settings.php">Settings</a>
                        <a href="/2025/vote/logout.php">Logout</a>
                    <?php elseif (isLoggedIn()): ?>
                        <a href="/2025/vote/voter/dashboard.php">Vote Now</a>
                        <a href="/2025/vote/logout.php">Logout</a>
                    <?php else: ?>
                        <a href="/2025/vote/voter/index.php">Login</a>
                        <a href="/2025/vote/voter/register.php" class="btn btn-primary">Register</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>
    <?php
    $flash = getFlash();
    if ($flash): ?>
        <div class="container" style="margin-top: 20px;">
            <div style="padding: 15px; border-radius: 8px; background: <?php echo $flash['type'] == 'error' ? '#e74c3c' : '#2ecc71'; ?>; color: white;">
                <?php echo $flash['message']; ?>
            </div>
        </div>
    <?php endif; ?>
