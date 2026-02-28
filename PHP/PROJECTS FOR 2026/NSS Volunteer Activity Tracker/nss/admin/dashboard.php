<?php
require_once '../includes/db.php';
include '../includes/header.php';
include '../includes/auth_check.php';
checkAuth('admin');

// Fetch stats only
$total_volunteers = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='volunteer'")->fetch_assoc()['count'];
$total_events = $conn->query("SELECT COUNT(*) as count FROM events")->fetch_assoc()['count'];
$pending_requests = $conn->query("SELECT COUNT(*) as count FROM event_registrations WHERE status='Pending'")->fetch_assoc()['count'];
$pending_reports = $conn->query("SELECT COUNT(*) as count FROM activity_reports WHERE status='Pending'")->fetch_assoc()['count'];
?>

<div class="container">
    <h2 class="mb-2 mt-1">Admin Dashboard</h2>

    <div class="dashboard-stats">
        <div class="stat-card">
            <h3><?php echo $total_volunteers; ?></h3>
            <p>Total Volunteers</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $total_events; ?></h3>
            <p>Total Events Created</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $pending_requests; ?></h3>
            <p>Event Join Requests</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $pending_reports; ?></h3>
            <p>Pending Activity Reports</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 40px;">
        <a href="manage_events.php" class="btn btn-block text-center" style="padding: 20px;">
            <h3>📅 Manage Events</h3>
            <p>Post new events or edit existing ones</p>
        </a>
        <a href="manage_requests.php" class="btn btn-block text-center" style="padding: 20px; background-color: var(--secondary-color);">
            <h3>📩 Manage Requests</h3>
            <p>Approve/Reject volunteer join requests</p>
        </a>
        <a href="verify_reports.php" class="btn btn-block text-center" style="padding: 20px; background-color: var(--warning);">
            <h3>✅ Verify Reports</h3>
            <p>Review work done by volunteers</p>
        </a>
        <a href="manage_volunteers.php" class="btn btn-block text-center" style="padding: 20px; background-color: #555;">
            <h3>👥 Volunteers</h3>
            <p>View profiles and work history</p>
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
