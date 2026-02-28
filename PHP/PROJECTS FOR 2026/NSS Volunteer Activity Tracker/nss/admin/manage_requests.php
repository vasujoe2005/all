<?php
require_once '../includes/db.php';
include '../includes/header.php';
include '../includes/auth_check.php';
checkAuth('admin');

$msg = '';

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $req_id = intval($_POST['request_id']);
    $action = $_POST['action'];
    $status = ($action === 'approve') ? 'Approved' : 'Rejected';
    
    $sql = "UPDATE event_registrations SET status='$status' WHERE id=$req_id";
    if ($conn->query($sql)) {
        $msg = "Request $status.";
    }
}

// Fetch Pending Requests
$sql = "SELECT r.*, u.name as volunteer_name, u.id as volunteer_id, e.title as event_title, e.date as event_date
        FROM event_registrations r
        JOIN users u ON r.volunteer_id = u.id
        JOIN events e ON r.event_id = e.id
        WHERE r.status = 'Pending'
        ORDER BY r.request_date ASC";
$requests = $conn->query($sql);
?>

<div class="container">
    <h2>Manage Event Join Requests</h2>
    
    <?php if ($msg): ?>
        <div style="background: #e8f5e9; color: green; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <?php if ($requests->num_rows === 0): ?>
        <div style="text-align: center; padding: 40px; color: #666;">
            <p>No pending join requests at the moment.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Date Requested</th>
                        <th>Volunteer</th>
                        <th>Event</th>
                        <th>Event Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $requests->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('M d, Y', strtotime($row['request_date'])); ?></td>
                        <td>
                            <?php echo htmlspecialchars($row['volunteer_name']); ?>
                            <br>
                            <a href="volunteer_history.php?id=<?php echo $row['volunteer_id']; ?>" target="_blank" style="font-size: 0.8rem; color: var(--primary-color);">[View History]</a>
                        </td>
                        <td><?php echo htmlspecialchars($row['event_title']); ?></td>
                        <td><?php echo $row['event_date']; ?></td>
                        <td>
                            <form method="POST" style="display: inline-flex; gap: 5px;">
                                <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">Approve</button>
                                <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <h3 class="mt-1">Recent History (Last 10 Actions)</h3>
    <?php
    $history_sql = "SELECT r.*, u.name as volunteer_name, e.title as event_title 
                    FROM event_registrations r
                    JOIN users u ON r.volunteer_id = u.id
                    JOIN events e ON r.event_id = e.id
                    WHERE r.status != 'Pending'
                    ORDER BY r.request_date DESC LIMIT 10";
    $history = $conn->query($history_sql);
    ?>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Volunteer</th>
                    <th>Event</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($h = $history->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($h['volunteer_name']); ?></td>
                    <td><?php echo htmlspecialchars($h['event_title']); ?></td>
                    <td>
                        <span class="badge badge-<?php echo strtolower($h['status']); ?>">
                            <?php echo $h['status']; ?>
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
