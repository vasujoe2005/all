<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db_connect.php';
$admin_id = $_SESSION['user_id'];

// Get Applicants per Job
$apps_per_job = $conn->query("SELECT jobs.title, COUNT(applications.id) as count 
                              FROM jobs 
                              LEFT JOIN applications ON jobs.id = applications.job_id 
                              WHERE jobs.posted_by = $admin_id 
                              GROUP BY jobs.id");

// Get Application Status Distribution
$status_dist = $conn->query("SELECT applications.status, COUNT(*) as count 
                             FROM applications 
                             JOIN jobs ON applications.job_id = jobs.id 
                             WHERE jobs.posted_by = $admin_id 
                             GROUP BY applications.status");

?>
<?php include '../includes/header.php'; ?>

<section class="section">
    <div class="container">
        <h2>Recruitment <span class="text-gradient">Analytics</span></h2>

        <div class="card-grid" style="margin-top: 2rem;">
            <!-- Applicants per Job -->
            <div class="glass-panel" style="padding: 2rem;">
                <h3 style="margin-bottom: 2rem;">Applicants per Job</h3>
                <?php while($row = $apps_per_job->fetch_assoc()): ?>
                    <div style="margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-weight: 500;">
                            <span><?php echo htmlspecialchars($row['title']); ?></span>
                            <span><?php echo $row['count']; ?></span>
                        </div>
                        <div style="width: 100%; background: #f1f5f9; height: 10px; border-radius: 5px; overflow: hidden;">
                            <div style="height: 100%; background: var(--primary); width: <?php echo min(100, ($row['count'] * 10)); ?>%;"></div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Pipeline Status -->
            <div class="glass-panel" style="padding: 2rem;">
                <h3 style="margin-bottom: 2rem;">Pipeline Status</h3>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <?php while($row = $status_dist->fetch_assoc()): ?>
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 1rem; border: 1px solid #e2e8f0; border-radius: 8px;">
                            <span style="font-weight: 500;"><?php echo $row['status']; ?></span>
                            <span class="badge badge-purple" style="font-size: 1rem;"><?php echo $row['count']; ?></span>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
