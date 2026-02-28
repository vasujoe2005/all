<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db_connect.php';

if (!isset($_GET['id'])) {
    header("Location: applications.php");
    exit();
}

$app_id = $_GET['id'];
$admin_id = $_SESSION['user_id'];
$msg = '';

// Handle Actions
if (isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    $sql = "UPDATE applications SET status = '$new_status' WHERE id = $app_id";
    if ($conn->query($sql)) {
        $msg = "Status updated to " . $new_status;
        // Refresh app data
        $app['status'] = $new_status;
    }
}

if (isset($_POST['schedule_interview'])) {
    $date = $_POST['interview_date'];
    $mode = $_POST['interview_mode'];
    
    // Server-side validation for past dates
    if (strtotime($date) < time()) {
        $msg = "<span style='color: #dc2626;'>Error: Cannot schedule interviews in the past.</span>";
    } else {
        // Check if interview exists
        $conn->query("DELETE FROM interviews WHERE application_id = $app_id");
        
        $sql = "INSERT INTO interviews (application_id, interviewer_id, scheduled_at, mode) 
                VALUES ($app_id, $admin_id, '$date', '$mode')";
        
        if ($conn->query($sql)) {
            $conn->query("UPDATE applications SET status = 'Interview Scheduled' WHERE id = $app_id");
            $msg = "Interview scheduled for $date ($mode)";
            $app['status'] = 'Interview Scheduled';
        } else {
            $msg = "Error scheduling interview.";
        }
    }
}

// Fetch Application Details
$sql = "SELECT applications.*, jobs.title, users.name, users.email, users.phone,
        profiles.resume_path, profiles.skills, profiles.experience, profiles.education, profiles.bio
        FROM applications 
        JOIN jobs ON applications.job_id = jobs.id 
        JOIN users ON applications.candidate_id = users.id 
        LEFT JOIN profiles ON users.id = profiles.user_id
        WHERE applications.id = $app_id AND jobs.posted_by = $admin_id";

$result = $conn->query($sql);
if ($result->num_rows == 0) {
    die("Application not found or access denied.");
}
$app = $result->fetch_assoc();
?>
<?php include '../includes/header.php'; ?>

<section class="section">
    <div class="container">
        <a href="applications.php" style="text-decoration: none; color: var(--text-muted); margin-bottom: 1rem; display: inline-block;">
            &larr; Back to Applications
        </a>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            <!-- Candidate Details -->
            
            <div class="glass-panel" style="padding: 2.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem;">
                    <div>
                        <h2 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($app['name']); ?></h2>
                        <p style="color: var(--text-muted);"><?php echo htmlspecialchars($app['title']); ?></p>
                    </div>
                    <div>
                        <span class="badge badge-blue" style="font-size: 1rem; padding: 0.5rem 1rem;"><?php echo htmlspecialchars($app['status']); ?></span>
                    </div>
                </div>

                <?php if($msg): ?>
                    <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                        <?php echo $msg; ?>
                    </div>
                <?php endif; ?>

                <div style="margin-bottom: 2rem;">
                    <h3>Cover Letter</h3>
                    <div style="background: #f8fafc; padding: 1.5rem; border-radius: 8px; margin-top: 1rem; font-style: italic; color: var(--text-main);">
                        "<?php echo nl2br(htmlspecialchars($app['cover_letter'])); ?>"
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <h4 style="color: var(--text-muted); margin-bottom: 0.5rem;">Email</h4>
                        <p><?php echo htmlspecialchars($app['email']); ?></p>
                    </div>
                    <div>
                        <h4 style="color: var(--text-muted); margin-bottom: 0.5rem;">Phone</h4>
                        <p><?php echo htmlspecialchars($app['phone'] ?? 'N/A'); ?></p>
                    </div>
                </div>

                <div style="margin-bottom: 2rem;">
                    <h4 style="color: var(--text-muted); margin-bottom: 0.5rem;">Bio</h4>
                    <p><?php echo nl2br(htmlspecialchars($app['bio'] ?? 'No bio provided.')); ?></p>
                </div>

                <div style="margin-bottom: 2rem;">
                    <h4 style="color: var(--text-muted); margin-bottom: 0.5rem;">Skills</h4>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                        <?php 
                        $skills = explode(',', $app['skills'] ?? '');
                        foreach($skills as $skill):
                            if(trim($skill)):
                        ?>
                            <span style="background: #e0e7ff; color: var(--primary); padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.9rem;">
                                <?php echo htmlspecialchars(trim($skill)); ?>
                            </span>
                        <?php endif; endforeach; ?>
                    </div>
                </div>

                <div style="margin-bottom: 2rem;">
                    <h4 style="color: var(--text-muted); margin-bottom: 0.5rem;">Experience</h4>
                    <p><?php echo nl2br(htmlspecialchars($app['experience'] ?? 'N/A')); ?></p>
                </div>

                <div style="margin-bottom: 2rem;">
                    <h4 style="color: var(--text-muted); margin-bottom: 0.5rem;">Education</h4>
                    <p><?php echo nl2br(htmlspecialchars($app['education'] ?? 'N/A')); ?></p>
                </div>

                <?php if(!empty($app['resume_path'])): ?>
                    <a href="../uploads/<?php echo $app['resume_path']; ?>" target="_blank" class="btn btn-secondary" style="width: 100%;">
                        <i class="fa-solid fa-file-pdf" style="margin-right: 0.5rem;"></i> View Resume
                    </a>
                <?php else: ?>
                    <button disabled class="btn btn-secondary" style="width: 100%; opacity: 0.6;">No Resume Uploaded</button>
                <?php endif; ?>
            </div>

            <!-- Action Panel -->
            <div>
                <div class="glass-panel" style="padding: 1.5rem; position: sticky; top: 100px;">
                    <h3 style="margin-bottom: 1.5rem;">Take Action</h3>
                    
                    <form method="POST">
                        <input type="hidden" name="update_status" value="1">
                        
                        <div style="display: flex; flex-direction: column; gap: 1rem;">
                            <button name="status" value="Shortlisted" class="btn btn-primary" style="background: var(--accent);">
                                <i class="fa-solid fa-star" style="margin-right: 0.5rem;"></i> Shortlist Candidate
                            </button>
                            
                            <button name="status" value="Hired" class="btn btn-primary" style="background: var(--success);">
                                <i class="fa-solid fa-check" style="margin-right: 0.5rem;"></i> Hire Candidate
                            </button>
                            
                            <button name="status" value="Rejected" class="btn btn-primary" style="background: var(--danger);">
                                <i class="fa-solid fa-xmark" style="margin-right: 0.5rem;"></i> Reject Application
                            </button>
                        </div>
                    </form>

                    <h4 style="margin: 2rem 0 1rem; color: var(--text-muted); border-top: 1px solid #e2e8f0; padding-top: 1rem;">Schedule Interview</h4>
                    <form method="POST">
                        <input type="hidden" name="schedule_interview" value="1">
                        <div class="form-group">
                            <label class="form-label">Date & Time</label>
                            <input type="datetime-local" name="interview_date" required class="form-control" min="<?php echo date('Y-m-d\TH:i'); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Mode</label>
                            <select name="interview_mode" class="form-control">
                                <option value="Online">Online / Video</option>
                                <option value="In-Person">In-Person</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-secondary" style="width: 100%; justify-content: center; color: var(--primary); border-color: var(--primary);">
                            <i class="fa-solid fa-calendar-plus" style="margin-right: 0.5rem;"></i> Schedule
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
