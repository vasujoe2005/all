<nav class="navbar">
    <div style="font-weight: bold; font-size: 1.25rem; color: var(--primary);">
        <i class="fas fa-graduation-cap"></i> Student Portal
    </div>
    <div class="nav-links">
        <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a>
        <a href="post_query.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'post_query.php' ? 'active' : ''; ?>">Post Query</a>
        <a href="view_responses.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'view_responses.php' ? 'active' : ''; ?>">My Queries</a>
        <a href="active_sessions.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'active_sessions.php' ? 'active' : ''; ?>">Active Sessions</a>
        <a href="submit_feedback.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'submit_feedback.php' ? 'active' : ''; ?>">Feedback</a>
        <a href="../logout.php" style="color: var(--danger);">Logout</a>
    </div>
</nav>
