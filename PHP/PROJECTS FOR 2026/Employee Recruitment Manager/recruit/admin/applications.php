<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db_connect.php';
$admin_id = $_SESSION['user_id'];

$sql = "SELECT applications.*, users.name as candidate_name, jobs.title 
        FROM applications 
        JOIN users ON applications.candidate_id = users.id 
        JOIN jobs ON applications.job_id = jobs.id 
        WHERE jobs.posted_by = $admin_id 
        ORDER BY applied_at DESC";

$applications = $conn->query($sql);
?>
<?php include '../includes/header.php'; ?>

<section class="section">
    <div class="container">
        <h2>Manage <span class="text-gradient">Applications</span></h2>
        
        <div class="glass-panel" style="margin-top: 2rem;">
            <?php if ($applications->num_rows > 0): ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid #e2e8f0; background: rgba(0,0,0,0.02);">
                            <th style="text-align: left; padding: 1.5rem;">Candidate</th>
                            <th style="text-align: left; padding: 1.5rem;">Job Position</th>
                            <th style="text-align: left; padding: 1.5rem;">Date</th>
                            <th style="text-align: left; padding: 1.5rem;">Status</th>
                            <th style="text-align: right; padding: 1.5rem;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $applications->fetch_assoc()): ?>
                            <tr style="border-bottom: 1px solid #f8fafc; transition: background 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                                <td style="padding: 1.5rem; font-weight: 500;"><?php echo htmlspecialchars($row['candidate_name']); ?></td>
                                <td style="padding: 1.5rem;"><?php echo htmlspecialchars($row['title']); ?></td>
                                <td style="padding: 1.5rem; color: var(--text-muted);"><?php echo date('M d, Y', strtotime($row['applied_at'])); ?></td>
                                <td style="padding: 1.5rem;">
                                    <?php 
                                        $status = $row['status'];
                                        $badge = 'badge-blue';
                                        if($status == 'Shortlisted') $badge = 'badge-purple';
                                        if($status == 'Hired') $badge = 'badge-green';
                                        if($status == 'Rejected') $badge = 'badge-red'; // assume red style or default fallback
                                    ?>
                                    <span class="badge <?php echo $badge; ?>" style="<?php if($status=='Rejected') echo 'background:#fee2e2;color:#dc2626;'; ?>"><?php echo $status; ?></span>
                                </td>
                                <td style="padding: 1.5rem; text-align: right;">
                                    <a href="application_review.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Review</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="padding: 3rem; text-align: center; color: var(--text-muted);">
                    No applications found.
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
