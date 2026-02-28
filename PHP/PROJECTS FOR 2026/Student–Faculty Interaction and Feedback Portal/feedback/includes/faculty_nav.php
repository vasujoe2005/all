<nav class="navbar">
    <div style="font-weight: bold; font-size: 1.25rem; color: var(--primary);">
        <i class="fas fa-chalkboard-teacher"></i> Faculty Portal
    </div>
    <div class="nav-links">
        <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a>
        <a href="view_queries.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'view_queries.php' ? 'active' : ''; ?>">Queries</a>
        <a href="view_feedback.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'view_feedback.php' ? 'active' : ''; ?>">Gen. Feedback</a>
        <a href="manage_sessions.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_sessions.php' ? 'active' : ''; ?>">Sessions</a>
        <a href="../logout.php" style="color: var(--danger);">Logout</a>
    </div>
</nav>
