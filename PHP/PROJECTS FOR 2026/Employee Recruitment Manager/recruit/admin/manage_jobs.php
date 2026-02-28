<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db_connect.php';
$admin_id = $_SESSION['user_id'];

// Handle Actions
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM jobs WHERE id=$id AND posted_by=$admin_id");
    header("Location: manage_jobs.php");
}
if (isset($_GET['close'])) {
    $id = $_GET['close'];
    $conn->query("UPDATE jobs SET status='closed' WHERE id=$id AND posted_by=$admin_id");
    header("Location: manage_jobs.php");
}

$jobs = $conn->query("SELECT * FROM jobs WHERE posted_by = $admin_id ORDER BY created_at DESC");
?>
<?php include '../includes/header.php'; ?>

<section class="section">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2>My <span class="text-gradient">Jobs</span></h2>
            <a href="post_job.php" class="btn btn-primary">Post New Job</a>
        </div>

        <div class="glass-panel">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <th style="padding: 1.5rem; text-align: left;">Title</th>
                        <th style="padding: 1.5rem; text-align: left;">Status</th>
                        <th style="padding: 1.5rem; text-align: left;">Posted</th>
                        <th style="padding: 1.5rem; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $jobs->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid #f8fafc;">
                            <td style="padding: 1.5rem; font-weight: 500;">
                                <?php echo htmlspecialchars($row['title']); ?>
                                <div style="font-size: 0.85rem; color: var(--text-muted); font-weight: normal;"><?php echo htmlspecialchars($row['location']); ?></div>
                            </td>
                            <td style="padding: 1.5rem;">
                                <span class="badge <?php echo $row['status'] == 'open' ? 'badge-green' : 'badge-blue'; ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td style="padding: 1.5rem; color: var(--text-muted);">
                                <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                            </td>
                            <td style="padding: 1.5rem; text-align: right;">
                                <a href="../job_details.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary" style="font-size: 0.8rem; padding: 0.25rem 0.5rem; margin-right: 0.5rem;">View</a>
                                <?php if($row['status'] == 'open'): ?>
                                    <a href="?close=<?php echo $row['id']; ?>" class="btn btn-secondary" style="font-size: 0.8rem; padding: 0.25rem 0.5rem; color: var(--warning); border-color: var(--warning);">Close</a>
                                <?php endif; ?>
                                <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-secondary" style="font-size: 0.8rem; padding: 0.25rem 0.5rem; color: var(--danger); border-color: var(--danger);" onclick="return confirm('Are you sure? This will delete all applications associated.');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
