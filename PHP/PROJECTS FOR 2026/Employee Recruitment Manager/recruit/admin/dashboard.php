<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db_connect.php';

$admin_id = $_SESSION['user_id'];

// Fetch Stats
$total_jobs = $conn->query("SELECT COUNT(*) FROM jobs WHERE posted_by = $admin_id")->fetch_row()[0];
$active_jobs = $conn->query("SELECT COUNT(*) FROM jobs WHERE posted_by = $admin_id AND status = 'open'")->fetch_row()[0];
// Ensure the joins are correct. Applications are linked to jobs, jobs are linked to admin.
$total_applications = $conn->query("SELECT COUNT(*) FROM applications 
                                    JOIN jobs ON applications.job_id = jobs.id 
                                    WHERE jobs.posted_by = $admin_id")->fetch_row()[0];
?>
<?php include '../includes/header.php'; ?>

<section class="section">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2>Admin <span class="text-gradient">Dashboard</span></h2>
            <a href="post_job.php" class="btn btn-primary"><i class="fa-solid fa-plus" style="margin-right: 0.5rem;"></i> Post New Job</a>
        </div>

        <!-- Stats Row -->
        <div class="card-grid" style="margin-bottom: 3rem;">
            <div class="glass-panel" style="padding: 2rem;">
                <h4 style="color: var(--text-muted); font-weight: 500;">Total Posted Jobs</h4>
                <div style="font-size: 3rem; font-weight: 700; color: var(--primary);"><?php echo $total_jobs; ?></div>
            </div>
            <div class="glass-panel" style="padding: 2rem;">
                <h4 style="color: var(--text-muted); font-weight: 500;">Active Listings</h4>
                <div style="font-size: 3rem; font-weight: 700; color: var(--success);"><?php echo $active_jobs; ?></div>
            </div>
            <div class="glass-panel" style="padding: 2rem;">
                <h4 style="color: var(--text-muted); font-weight: 500;">Total Applications</h4>
                <div style="font-size: 3rem; font-weight: 700; color: var(--secondary);"><?php echo $total_applications; ?></div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
            <!-- Quick Menu -->
            <div>
                <h3 style="margin-bottom: 1.5rem;">Manage</h3>
                <div class="glass-panel" style="overflow: hidden;">
                    <a href="manage_jobs.php" style="display: block; padding: 1.5rem; border-bottom: 1px solid #e2e8f0; text-decoration: none; color: var(--text-main); transition: background 0.2s;">
                        <i class="fa-solid fa-briefcase" style="width: 24px; color: var(--primary);"></i> My Jobs
                    </a>
                    <a href="applications.php" style="display: block; padding: 1.5rem; border-bottom: 1px solid #e2e8f0; text-decoration: none; color: var(--text-main); transition: background 0.2s;">
                        <i class="fa-solid fa-users-viewfinder" style="width: 24px; color: var(--secondary);"></i> Review Applications
                    </a>
                    <a href="reports.php" style="display: block; padding: 1.5rem; text-decoration: none; color: var(--text-main); transition: background 0.2s;">
                        <i class="fa-solid fa-chart-pie" style="width: 24px; color: var(--accent);"></i> Reports
                    </a>
                </div>
            </div>

            <!-- Recent Activity / Applications -->
            <div>
                <h3 style="margin-bottom: 1.5rem;">Recent Applications</h3>
                <div class="glass-panel">
                    <?php
                    $rec_apps = $conn->query("SELECT applications.*, users.name as candidate_name, jobs.title 
                                              FROM applications 
                                              JOIN users ON applications.candidate_id = users.id 
                                              JOIN jobs ON applications.job_id = jobs.id 
                                              WHERE jobs.posted_by = $admin_id 
                                              ORDER BY applications.applied_at DESC LIMIT 5");
                    
                    if ($rec_apps->num_rows > 0):
                    ?>
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <th style="text-align: left; padding: 1rem;">Candidate</th>
                                    <th style="text-align: left; padding: 1rem;">Job</th>
                                    <th style="text-align: left; padding: 1rem;">Status</th>
                                    <th style="text-align: right; padding: 1rem;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $rec_apps->fetch_assoc()): ?>
                                    <tr style="border-bottom: 1px solid #f1f5f9;">
                                        <td style="padding: 1rem;"><?php echo htmlspecialchars($row['candidate_name']); ?></td>
                                        <td style="padding: 1rem;"><?php echo htmlspecialchars($row['title']); ?></td>
                                        <td style="padding: 1rem;">
                                            <span class="badge badge-blue"><?php echo htmlspecialchars($row['status']); ?></span>
                                        </td>
                                        <td style="padding: 1rem; text-align: right;">
                                            <a href="application_review.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary" style="font-size: 0.8rem; padding: 0.25rem 0.5rem;">Review</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div style="padding: 2rem; text-align: center; color: var(--text-muted);">
                            No recent applications.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
