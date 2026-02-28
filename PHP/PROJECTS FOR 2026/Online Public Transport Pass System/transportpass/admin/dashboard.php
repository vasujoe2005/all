<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../config/db.php';

// Stats QUERY
$total_users = $conn->query("SELECT count(*) as c FROM users WHERE role='user'")->fetch_assoc()['c'];
$pending_apps = $conn->query("SELECT count(*) as c FROM passes WHERE status='pending'")->fetch_assoc()['c'];
$active_passes = $conn->query("SELECT count(*) as c FROM passes WHERE status='approved' AND expiry_date >= CURDATE()")->fetch_assoc()['c'];
$total_rev = $conn->query("SELECT SUM(c.price) as s FROM passes p JOIN pass_categories c ON p.category_id = c.id WHERE p.status='approved'")->fetch_assoc()['s'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Online Public Transport Pass System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                Online Public Transport Pass System Admin
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item active">
                    <i data-lucide="layout-dashboard" size="20"></i> Dashboard
                </a>
                <a href="applications.php" class="nav-item">
                    <i data-lucide="file-text" size="20"></i> Applications
                </a>
                <a href="categories.php" class="nav-item">
                    <i data-lucide="tags" size="20"></i> Categories
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-wrapper">
            <div class="top-navbar">
                <a href="../logout.php" class="btn btn-secondary" style="font-size:0.85rem;">Logout</a>
            </div>
            
            <div class="content-area">
                <div class="page-header">
                    <h1 class="page-title">Dashboard Overview</h1>
                    <div style="font-size: 0.9rem; color: var(--text-muted);"><?php echo date('l, F j, Y'); ?></div>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Total Users</div>
                            <div class="stat-value"><?php echo $total_users; ?></div>
                        </div>
                        <div style="background: #eff6ff; padding: 10px; border-radius: 8px; color: #3b82f6;">
                            <i data-lucide="users" size="24"></i>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Pending Applications</div>
                            <div class="stat-value" style="color: #f59e0b;"><?php echo $pending_apps; ?></div>
                        </div>
                        <div style="background: #fffbeb; padding: 10px; border-radius: 8px; color: #f59e0b;">
                            <i data-lucide="clock" size="24"></i>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Active Passes</div>
                            <div class="stat-value" style="color: #10b981;"><?php echo $active_passes; ?></div>
                        </div>
                        <div style="background: #ecfdf5; padding: 10px; border-radius: 8px; color: #10b981;">
                            <i data-lucide="check-circle" size="24"></i>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Total Revenue</div>
                            <div class="stat-value">₹<?php echo number_format($total_rev, 0); ?></div>
                        </div>
                        <div style="background: #eff6ff; padding: 10px; border-radius: 8px; color: #3b82f6;">
                            <i data-lucide="banknote" size="24"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>
