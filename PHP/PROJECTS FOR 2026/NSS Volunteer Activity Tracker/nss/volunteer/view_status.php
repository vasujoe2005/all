<?php
require_once '../includes/db.php';
include '../includes/header.php';
include '../includes/auth_check.php';
checkAuth('volunteer');

$user_id = $_SESSION['user_id'];
$sql = "SELECT r.*, e.title as event_title 
        FROM activity_reports r 
        LEFT JOIN events e ON r.event_id = e.id 
        WHERE r.volunteer_id = $user_id 
        ORDER BY r.date DESC";
$result = $conn->query($sql);
?>

<div class="container">
    <h2>My Volunteering History</h2>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Activity</th>
                    <th>Hours</th>
                    <th>Location</th>
                    <th>Description</th>
                    <th>Proof</th>
                    <th>Report</th>
                    <th>Status</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['date']; ?></td>
                        <td><?php echo htmlspecialchars($row['event_title'] ? $row['event_title'] : $row['event_type']); ?></td>
                        <td><?php echo $row['duration']; ?></td>
                        <td><?php echo htmlspecialchars($row['location']); ?></td>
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
                                <a href="../<?php echo $row['report_file']; ?>" target="_blank" class="btn btn-sm" style="background: #333; color: white;">📄 PDF</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                                $badgeClass = 'badge-pending';
                                if ($row['status'] == 'Approved') $badgeClass = 'badge-approved';
                                if ($row['status'] == 'Rejected') $badgeClass = 'badge-rejected';
                            ?>
                            <span class="badge <?php echo $badgeClass; ?>"><?php echo $row['status']; ?></span>
                        </td>
                        <td><?php echo htmlspecialchars($row['remarks']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center">No activity reports found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
