<?php
require_once '../includes/db.php';
include '../includes/header.php';
include '../includes/auth_check.php';
checkAuth('admin');

if (!isset($_GET['id'])) {
    echo "<div class='container'><p>No volunteer ID provided.</p></div>";
    include '../includes/footer.php';
    exit();
}

$vol_id = intval($_GET['id']);
$volunteer = $conn->query("SELECT * FROM users WHERE id=$vol_id AND role='volunteer'")->fetch_assoc();

if (!$volunteer) {
    echo "<div class='container'><p>Volunteer not found.</p></div>";
    include '../includes/footer.php';
    exit();
}

// Stats
$stats = $conn->query("SELECT COUNT(*) as event_count, SUM(duration) as total_hours FROM activity_reports WHERE volunteer_id=$vol_id AND status='Approved'")->fetch_assoc();

// Event History (Approvals)
$events_history = $conn->query("SELECT r.status, e.title, e.date 
                               FROM event_registrations r 
                               JOIN events e ON r.event_id = e.id 
                               WHERE r.volunteer_id=$vol_id 
                               ORDER BY e.date DESC");

// Work History (Reports)
$reports_history = $conn->query("SELECT r.*, e.title as event_title 
                                FROM activity_reports r 
                                LEFT JOIN events e ON r.event_id = e.id 
                                WHERE r.volunteer_id=$vol_id 
                                ORDER BY r.date DESC");
?>

<div class="container">
    <a href="manage_requests.php" class="btn btn-secondary mb-1">← Back to Requests</a>
    
    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: var(--box-shadow); margin-bottom: 20px;">
        <h2 style="color: var(--primary-color);"><?php echo htmlspecialchars($volunteer['name']); ?></h2>
        <p>Email: <?php echo htmlspecialchars($volunteer['email']); ?></p>
        <p>Joined: <?php echo date('M d, Y', strtotime($volunteer['created_at'])); ?></p>
        <hr style="margin: 15px 0;">
        <div style="display: flex; gap: 40px;">
            <div>
                <strong>Total Service Hours:</strong> 
                <span style="font-size: 1.2rem; display: block;"><?php echo $stats['total_hours'] ? $stats['total_hours'] : 0; ?> hours</span>
            </div>
            <div>
                <strong>Events Completed:</strong> 
                <span style="font-size: 1.2rem; display: block;"><?php echo $stats['event_count']; ?></span>
            </div>
        </div>
    </div>

    <h3>Event Join Request History</h3>
    <div class="table-responsive mb-2">
        <table>
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($events_history->num_rows > 0): ?>
                    <?php while($row = $events_history->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo $row['date']; ?></td>
                        <td><span class="badge badge-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3">No event requests found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <h3>Activity / Work History</h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Activity</th>
                    <th>Hours</th>
                    <th>Description</th>
                    <th>Proof</th>
                    <th>Report</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($reports_history->num_rows > 0): ?>
                    <?php while($row = $reports_history->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['date']; ?></td>
                        <td><?php echo htmlspecialchars($row['event_title'] ? $row['event_title'] : $row['event_type']); ?></td>
                        <td><?php echo $row['duration']; ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <td>
                            <?php if($row['photo']): ?>
                                <a href="../<?php echo $row['photo']; ?>" target="_blank" style="color: var(--primary-color);">View</a>
                            <?php else: ?>
                                <span style="color: #999;">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($row['report_file']): ?>
                                <a href="../<?php echo $row['report_file']; ?>" target="_blank" class="btn btn-sm" style="background: #333; color: white;">📄 View</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><span class="badge badge-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6">No work reports found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
