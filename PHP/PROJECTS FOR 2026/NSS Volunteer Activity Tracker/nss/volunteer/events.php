<?php
require_once '../includes/db.php';
include '../includes/header.php';
include '../includes/auth_check.php';
checkAuth('volunteer');

$user_id = $_SESSION['user_id'];
$msg = '';

// Handle Request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = intval($_POST['event_id']);
    
    // Check if already requested
    $check = $conn->query("SELECT id FROM event_registrations WHERE volunteer_id=$user_id AND event_id=$event_id");
    if ($check->num_rows > 0) {
        $msg = "You have already put in a request for this event.";
    } else {
        $sql = "INSERT INTO event_registrations (volunteer_id, event_id, status) VALUES ($user_id, $event_id, 'Pending')";
        if ($conn->query($sql)) {
            $msg = "Request sent successfully! Wait for Admin approval.";
        }
    }
}

// Get Upcoming Events
$today = date('Y-m-d');
$sql = "SELECT e.*, 
        (SELECT status FROM event_registrations r WHERE r.event_id = e.id AND r.volunteer_id = $user_id) as request_status
        FROM events e 
        WHERE e.date >= '$today' 
        ORDER BY e.date ASC";
$events = $conn->query($sql);
?>

<div class="container">
    <h2>Upcoming Events</h2>
    
    <?php if ($msg): ?>
        <div style="background: #e8f5e9; color: green; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <div class="events-grid" style="display: grid; gap: 20px;">
        <?php if ($events->num_rows > 0): ?>
            <?php while($row = $events->fetch_assoc()): ?>
                <div class="stat-card" style="text-align: left; transition: none; transform: none; cursor: default;">
                    <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap;">
                        <div>
                            <h3 style="color: var(--primary-color); margin-bottom: 5px;"><?php echo htmlspecialchars($row['title']); ?></h3>
                            <p class="mb-1" style="color: #666;">
                                📅 <strong><?php echo date('M d, Y', strtotime($row['date'])); ?></strong> &nbsp;|&nbsp; 
                                📍 <?php echo htmlspecialchars($row['location']); ?>
                            </p>
                            <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                        </div>
                        <div style="margin-top: 15px;">
                            <?php if (!$row['request_status']): ?>
                                <form method="POST">
                                    <input type="hidden" name="event_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="btn">Request to Join</button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-secondary" disabled>
                                    Status: <?php echo $row['request_status']; ?>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No upcoming events available.</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
