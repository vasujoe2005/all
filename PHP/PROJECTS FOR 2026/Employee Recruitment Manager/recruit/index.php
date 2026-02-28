<?php
require_once 'includes/db_connect.php';

// Fetch recent jobs
$sql = "SELECT jobs.*, users.name as employer_name FROM jobs 
        LEFT JOIN users ON jobs.posted_by = users.id 
        WHERE status = 'open' 
        ORDER BY created_at DESC LIMIT 6";
$result = $conn->query($sql);
?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section style="position: relative; padding: 6rem 0; overflow: hidden;">
    <div class="container" style="position: relative; z-index: 10;">
        <div style="max-width: 700px;">
            <h1 class="animate-fade-in" style="margin-bottom: 1.5rem;">
                Find Your <span class="text-gradient">Dream Job</span> <br> or the Perfect Candidate.
            </h1>
            <p class="animate-fade-in" style="font-size: 1.25rem; color: var(--text-muted); margin-bottom: 2.5rem; animation-delay: 0.1s;">
                The most efficient employee recruitment manager. Streamline hiring, manage applications, and connect with top talent instantly.
            </p>
            <div class="animate-fade-in" style="display: flex; gap: 1rem; animation-delay: 0.2s;">
                <a href="jobs.php" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem;">Browse Jobs</a>
                <a href="register.php" class="btn btn-secondary" style="padding: 1rem 2rem; font-size: 1.1rem;">Post a Job</a>
            </div>
        </div>
    </div>
    
    <!-- Decorative background elements -->
    <div style="position: absolute; top: 10%; right: -10%; width: 600px; height: 600px; background: radial-gradient(circle, rgba(79,70,229,0.15) 0%, rgba(255,255,255,0) 70%); border-radius: 50%;"></div>
</section>

<!-- Stats / Features -->
<section class="section" style="background: rgba(255,255,255,0.5);">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div class="glass-panel hover-lift" style="padding: 2rem; text-align: center;">
                <div style="font-size: 2.5rem; color: var(--primary); margin-bottom: 1rem;">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h3>For Candidates</h3>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">Build your profile, upload resumes, and apply to top companies with one click.</p>
            </div>
            <div class="glass-panel hover-lift" style="padding: 2rem; text-align: center;">
                <div style="font-size: 2.5rem; color: var(--secondary); margin-bottom: 1rem;">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <h3>For Recruiters</h3>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">Post jobs, track candidates, and schedule interviews seamlessly.</p>
            </div>
            <div class="glass-panel hover-lift" style="padding: 2rem; text-align: center;">
                <div style="font-size: 2.5rem; color: var(--accent); margin-bottom: 1rem;">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <h3>Real-time Insights</h3>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">Get analytics on applications and hiring efficiency instantly.</p>
            </div>
        </div>
    </div>
</section>

<!-- Recent Jobs -->
<section class="section">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: end; margin-bottom: 2rem;">
            <h2>Recent <span class="text-gradient">Openings</span></h2>
            <a href="jobs.php" style="color: var(--primary); text-decoration: none; font-weight: 600;">View all jobs &rarr;</a>
        </div>
        
        <div class="card-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="job-card hover-lift">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                            <span class="badge badge-purple"><?php echo htmlspecialchars($row['type']); ?></span>
                            <span style="font-size: 0.875rem; color: var(--text-muted);"><?php echo date('M d', strtotime($row['created_at'])); ?></span>
                        </div>
                        <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">
                            <a href="job_details.php?id=<?php echo $row['id']; ?>" style="text-decoration: none; color: inherit;">
                                <?php echo htmlspecialchars($row['title']); ?>
                            </a>
                        </h3>
                        <p style="color: var(--text-muted); margin-bottom: 1rem; font-size: 0.9rem;">
                            <i class="fa-solid fa-building"></i> <?php echo htmlspecialchars($row['employer_name'] ?? 'Company'); ?>
                        </p>
                        <p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.9rem;">
                            <i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($row['location']); ?>
                        </p>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 600; color: var(--text-main);"><?php echo str_replace('$', '₹', htmlspecialchars($row['salary'])); ?></span>
                            <a href="job_details.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Details</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="glass-panel" style="grid-column: 1 / -1; padding: 3rem; text-align: center;">
                    <p style="color: var(--text-muted); margin-bottom: 1rem;">No jobs posted yet.</p>
                    <a href="register.php" class="btn btn-primary">Be the first to post</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
