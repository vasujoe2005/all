<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_GET['id'])) {
    header("Location: jobs.php");
    exit();
}

$job_id = $_GET['id'];
$user_id = $_SESSION['user_id'] ?? 0;
$msg = '';
$err = '';

// Handle Application
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    if ($_SESSION['role'] !== 'candidate') {
        $err = "Only candidates can apply for jobs.";
    } else {
        // Check if already applied
        $check = $conn->query("SELECT id FROM applications WHERE job_id = $job_id AND candidate_id = $user_id");
        if ($check->num_rows > 0) {
            $err = "You have already applied for this position.";
        } else {
            $cover_letter = $conn->real_escape_string($_POST['cover_letter']);
            $sql = "INSERT INTO applications (job_id, candidate_id, cover_letter) VALUES ($job_id, $user_id, '$cover_letter')";
            if ($conn->query($sql)) {
                $msg = "Application submitted successfully!";
            } else {
                $err = "Error submitting application.";
            }
        }
    }
}

// Fetch Job Details
$result = $conn->query("SELECT jobs.*, users.name as employer_name FROM jobs LEFT JOIN users ON jobs.posted_by = users.id WHERE jobs.id = $job_id");
if ($result->num_rows == 0) {
    die("Job not found");
}
$job = $result->fetch_assoc();

// Check application status for UI
$has_applied = false;
if ($user_id) {
    $check = $conn->query("SELECT id FROM applications WHERE job_id = $job_id AND candidate_id = $user_id");
    if ($check->num_rows > 0) $has_applied = true;
}
?>
<?php include 'includes/header.php'; ?>

<section class="section">
    <div class="container">
        <div style="max-width: 900px; margin: 0 auto;">
            <a href="jobs.php" style="text-decoration: none; color: var(--text-muted); margin-bottom: 1rem; display: inline-block;">
                &larr; Back to Listings
            </a>

            <div class="glass-panel" style="padding: 3rem;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 2rem;">
                    <div>
                        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($job['title']); ?></h1>
                        <div style="font-size: 1.1rem; color: var(--text-muted); display: flex; gap: 1.5rem;">
                            <span><i class="fa-solid fa-building"></i> <?php echo htmlspecialchars($job['employer_name']); ?></span>
                            <span><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                            <span><i class="fa-solid fa-clock"></i> <?php echo htmlspecialchars($job['type']); ?></span>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary); margin-bottom: 0.5rem;"><?php echo str_replace('$', '₹', htmlspecialchars($job['salary'])); ?></div>
                        <span class="badge badge-green">Open</span>
                    </div>
                </div>

                <div style="margin-bottom: 3rem;">
                    <h3 style="margin-bottom: 1rem;">Job Description</h3>
                    <div style="color: var(--text-main); line-height: 1.8;">
                        <?php echo nl2br(htmlspecialchars($job['description'])); ?>
                    </div>
                </div>

                <div style="margin-bottom: 3rem;">
                    <h3 style="margin-bottom: 1rem;">Requirements</h3>
                    <div style="background: #f8fafc; padding: 1.5rem; border-radius: 8px; border-left: 4px solid var(--primary);">
                        <?php echo nl2br(htmlspecialchars($job['requirements'])); ?>
                    </div>
                </div>

                <!-- Application Section -->
                <?php if($msg): ?>
                    <div style="background: #dcfce7; color: #166534; padding: 1.5rem; border-radius: 8px; text-align: center; font-size: 1.2rem;">
                        <i class="fa-solid fa-check-circle"></i> <?php echo $msg; ?>
                    </div>
                <?php elseif($err): ?>
                    <div style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                        <?php echo $err; ?>
                    </div>
                <?php endif; ?>

                <?php if(!$has_applied && !$msg): ?>
                    <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] === 'candidate'): ?>
                        <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid #e2e8f0;">
                            <h3 style="margin-bottom: 1.5rem;">Apply for this Position</h3>
                            <form method="POST">
                                <div class="form-group">
                                    <label class="form-label">Cover Letter</label>
                                    <textarea name="cover_letter" rows="5" class="form-control" placeholder="Why are you a good fit for this role?"></textarea>
                                </div>
                                <button type="submit" name="apply" class="btn btn-primary" style="padding: 1rem 3rem; font-size: 1.1rem;">Submit Application</button>
                            </form>
                        </div>
                    <?php elseif(isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin'): ?>
                        <div style="margin-top: 2rem; color: var(--text-muted); font-style: italic;">
                            Administrators cannot apply for jobs.
                        </div>
                    <?php else: ?>
                        <div style="margin-top: 3rem; text-align: center;">
                            <a href="login.php" class="btn btn-primary" style="padding: 1rem 3rem;">Login to Apply</a>
                            <p style="margin-top: 0.5rem; color: var(--text-muted);">Don't have an account? <a href="register.php">Sign up</a></p>
                        </div>
                    <?php endif; ?>
                <?php elseif($has_applied && !$msg): ?>
                    <div style="margin-top: 2rem; text-align: center;">
                        <button disabled class="btn btn-secondary" style="opacity: 0.7; cursor: not-allowed;">Already Applied</button>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
