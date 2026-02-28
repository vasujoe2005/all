<?php
require_once '../includes/db.php';
include '../includes/header.php';
include '../includes/auth_check.php';
checkAuth('admin');

// Fetch all volunteers with their total hours
$sql = "SELECT u.id, u.name, u.email, u.created_at, 
        COALESCE(SUM(ar.duration), 0) as total_hours 
        FROM users u 
        LEFT JOIN activity_reports ar ON u.id = ar.volunteer_id AND ar.status = 'Approved'
        WHERE u.role = 'volunteer' 
        GROUP BY u.id 
        ORDER BY u.name ASC";
$volunteers = $conn->query($sql);
?>

<div class="container">
    <h2>Volunteer Management</h2>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Join Date</th>
                    <th>Total Hours</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($volunteers->num_rows > 0): ?>
                    <?php while($row = $volunteers->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                        <td><?php echo $row['total_hours']; ?></td>
                        <td>
                            <a href="volunteer_history.php?id=<?php echo $row['id']; ?>" class="btn btn-sm">View Profile & History</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center">No volunteers found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
