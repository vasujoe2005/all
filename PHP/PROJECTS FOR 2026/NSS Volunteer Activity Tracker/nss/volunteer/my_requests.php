<?php
require_once '../includes/db.php';
include '../includes/header.php';
include '../includes/auth_check.php';
checkAuth('volunteer');

$user_id = $_SESSION['user_id'];

$sql = "SELECT r.*, e.title, e.date, e.location 
        FROM event_registrations r 
        JOIN events e ON r.event_id = e.id 
        WHERE r.volunteer_id = $user_id 
        ORDER BY r.request_date DESC";
$requests = $conn->query($sql);
?>

<div class="container">
    <h2>My Event Requests</h2>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Requested On</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($requests->num_rows > 0): ?>
                    <?php while($row = $requests->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo $row['date']; ?></td>
                        <td><?php echo date('M d, Y', strtotime($row['request_date'])); ?></td>
                        <td>
                            <span class="badge badge-<?php echo strtolower($row['status']); ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4">No requests found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        <a href="events.php" class="btn">Browse More Events</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
