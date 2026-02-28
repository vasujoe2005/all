<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
include 'config/db.php';

// Fetch active passes
$user_id = $_SESSION['user_id'];
$sql = "SELECT p.*, c.name as category_name, c.price 
        FROM passes p 
        JOIN pass_categories c ON p.category_id = c.id 
        WHERE p.user_id = ? 
        ORDER BY p.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Online Public Transport Pass System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                Online Public Transport Pass System
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item active">
                    <i data-lucide="ticket" size="20"></i> My Passes
                </a>
                <a href="apply_pass.php" class="nav-item">
                    <i data-lucide="plus-circle" size="20"></i> Apply New
                </a>
                <a href="profile.php" class="nav-item">
                    <i data-lucide="user" size="20"></i> Profile
                </a>
            </nav>
        </div>

        <div class="main-wrapper">
            <div class="top-navbar">
                <div style="margin-right: auto; font-weight: 500;">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></div>
                <a href="logout.php" class="btn btn-secondary" style="font-size:0.85rem;">Logout</a>
            </div>

            <div class="content-area">
                <div class="page-header">
                    <h1 class="page-title">My Passes</h1>
                    <a href="apply_pass.php" class="btn btn-primary">Apply New Pass</a>
                </div>

                <?php if($result->num_rows == 0): ?>
                    <div class="card" style="text-align: center; padding: 4rem 2rem;">
                        <div style="background: #f1f5f9; width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                            <i data-lucide="inbox" size="32" color="#64748b"></i>
                        </div>
                        <h3 style="margin-bottom: 0.5rem; color: var(--text-main);">No passes found</h3>
                        <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Start by applying for your first transport pass.</p>
                        <a href="apply_pass.php" class="btn btn-primary">Apply Now</a>
                    </div>
                <?php else: ?>
                    <div style="display: grid; gap: 1rem;">
                    <?php while($pass = $result->fetch_assoc()): ?>
                        <div class="card" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem;">
                            <div style="display: flex; align-items: center; gap: 1.5rem;">
                                <div style="width: 50px; height: 50px; background: #eff6ff; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <i data-lucide="bus" color="#2563eb"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 600; font-size: 1.1rem; margin-bottom: 0.25rem;">
                                        <?php echo htmlspecialchars($pass['category_name']); ?>
                                    </div>
                                    <div style="color: var(--text-muted); font-size: 0.9rem;">
                                        <?php echo htmlspecialchars($pass['source']); ?> <span style="margin: 0 0.5rem;">→</span> <?php echo htmlspecialchars($pass['destination']); ?>
                                    </div>
                                    <?php if($pass['status'] == 'approved'): ?>
                                    <div style="font-size: 0.8rem; color: #10b981; margin-top: 0.25rem;">
                                        Expires: <?php echo date('M d, Y', strtotime($pass['expiry_date'])); ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div style="text-align: right;">
                                <div style="margin-bottom: 0.5rem;">
                                    <span class="badge badge-<?php echo $pass['status'] == 'approved' ? 'success' : ($pass['status']?'warning':'error'); ?>">
                                        <?php echo ucfirst($pass['status']); ?>
                                    </span>
                                </div>
                                <?php if($pass['status'] == 'approved'): ?>
                                    <a href="download_pass.php?id=<?php echo $pass['id']; ?>" target="_blank" class="btn btn-secondary" style="padding: 0.4rem 1rem;">
                                        <i data-lucide="download" size="16"></i> Download Pass
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
    
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
