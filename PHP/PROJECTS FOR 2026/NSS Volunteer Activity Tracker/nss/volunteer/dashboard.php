<?php
require_once '../includes/db.php';
include '../includes/header.php';
include '../includes/auth_check.php';
checkAuth('volunteer');

$user_id = $_SESSION['user_id'];

// Minimal Stats
$total_hours = $conn->query("SELECT SUM(duration) as total FROM activity_reports WHERE volunteer_id=$user_id AND status='Approved'")->fetch_assoc()['total'];
?>

<div class="container">
    <div class="flex justify-between align-center mb-2 mt-1">
        <h2>Dashboard</h2>
    </div>

    <div class="dashboard-stats" style="grid-template-columns: 1fr;">
        <div class="stat-card" style="display: flex; justify-content: space-between; align-items: center; padding: 2rem;">
            <div>
                <h3><?php echo $total_hours ? $total_hours : 0; ?></h3>
                <p>Total Service Hours</p>
            </div>
            <div style="font-size: 3rem;">🕒</div>
        </div>
    </div>

    <!-- Navigation Menu (Since we are "seaparated pages") -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-top: 30px;">
        
        <a href="events.php" class="role-card" style="width: 100%; text-align: left; padding: 20px; display: flex; align-items: center; gap: 20px;">
            <div style="font-size: 2.5rem;">📅</div>
            <div>
                <h3 style="margin: 0;">Browse Events</h3>
                <p style="margin: 5px 0 0 0; color: #666;">Find upcoming events and request to join.</p>
            </div>
        </a>

        <a href="my_requests.php" class="role-card" style="width: 100%; text-align: left; padding: 20px; display: flex; align-items: center; gap: 20px;">
            <div style="font-size: 2.5rem;">📩</div>
            <div>
                <h3 style="margin: 0;">My Requests</h3>
                <p style="margin: 5px 0 0 0; color: #666;">Check approval status of your event requests.</p>
            </div>
        </a>

        <a href="submit_report.php" class="role-card" style="width: 100%; text-align: left; padding: 20px; display: flex; align-items: center; gap: 20px;">
            <div style="font-size: 2.5rem;">✍️</div>
            <div>
                <h3 style="margin: 0;">Submit Report</h3>
                <p style="margin: 5px 0 0 0; color: #666;">Report hours for completed activities.</p>
            </div>
        </a>

        <a href="view_status.php" class="role-card" style="width: 100%; text-align: left; padding: 20px; display: flex; align-items: center; gap: 20px;">
            <div style="font-size: 2.5rem;">📜</div>
            <div>
                <h3 style="margin: 0;">My History</h3>
                <p style="margin: 5px 0 0 0; color: #666;">View your approved hours and past reports.</p>
            </div>
        </a>

    </div>
</div>

<?php include '../includes/footer.php'; ?>
