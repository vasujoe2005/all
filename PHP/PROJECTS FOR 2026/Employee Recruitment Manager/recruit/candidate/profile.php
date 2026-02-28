<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'candidate') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db_connect.php';
$user_id = $_SESSION['user_id'];
$msg = '';
$err = '';

// Handle Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $skills = $conn->real_escape_string($_POST['skills']);
    $experience = $conn->real_escape_string($_POST['experience']);
    $education = $conn->real_escape_string($_POST['education']);
    $bio = $conn->real_escape_string($_POST['bio']);
    $phone = $conn->real_escape_string($_POST['phone']);

    // Handle File Upload
    $resume_path_sql = "";
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
        $upload_dir = '../uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        $file_ext = pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION);
        $new_name = "resume_" . $user_id . "_" . time() . "." . $file_ext;
        $target_file = $upload_dir . $new_name;

        if (move_uploaded_file($_FILES['resume']['tmp_name'], $target_file)) {
            $resume_path_sql = ", resume_path = '$new_name'";
        } else {
            $err = "Failed to upload resume.";
        }
    }

    $sql = "UPDATE profiles SET skills='$skills', experience='$experience', education='$education', bio='$bio' $resume_path_sql WHERE user_id='$user_id'";
    $user_sql = "UPDATE users SET phone='$phone' WHERE id='$user_id'";

    if ($conn->query($sql) && $conn->query($user_sql)) {
        $msg = "Profile updated successfully!";
    } else {
        $err = "Error updating profile: " . $conn->error;
    }
}

// Fetch current data
$result = $conn->query("SELECT profiles.*, users.phone FROM profiles JOIN users ON profiles.user_id = users.id WHERE profiles.user_id = $user_id");
if ($result->num_rows == 0) {
    // Should not happen if registered correctly, but safeguard
    $conn->query("INSERT INTO profiles (user_id) VALUES ($user_id)");
    $profile = ['skills'=>'','experience'=>'','education'=>'','bio'=>'','resume_path'=>'', 'phone'=>''];
} else {
    $profile = $result->fetch_assoc();
}
?>
<?php include '../includes/header.php'; ?>

<section class="section">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <a href="dashboard.php" style="text-decoration: none; color: var(--text-muted); margin-bottom: 1rem; display: inline-block;">
                &larr; Back to Dashboard
            </a>

            <div class="glass-panel" style="padding: 2.5rem;">
                <h2 style="margin-bottom: 2rem;">Edit Your Profile</h2>
                
                <?php if($msg): ?> <div style="padding: 1rem; background: #dcfce7; color: #166534; border-radius: 8px; margin-bottom: 1rem;"><?php echo $msg; ?></div> <?php endif; ?>
                <?php if($err): ?> <div style="padding: 1rem; background: #fee2e2; color: #dc2626; border-radius: 8px; margin-bottom: 1rem;"><?php echo $err; ?></div> <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label">Professional Bio</label>
                        <textarea name="bio" rows="3" class="form-control" placeholder="Briefly describe yourself..."><?php echo htmlspecialchars($profile['bio'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($profile['phone'] ?? ''); ?>" placeholder="e.g. +1 234 567 8900">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Skills (comma separated)</label>
                        <input type="text" name="skills" class="form-control" value="<?php echo htmlspecialchars($profile['skills'] ?? ''); ?>" placeholder="e.g. PHP, JavaScript, SQL">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Experience</label>
                        <textarea name="experience" rows="3" class="form-control" placeholder="Your work history..."><?php echo htmlspecialchars($profile['experience'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Education</label>
                        <textarea name="education" rows="2" class="form-control" placeholder="University, Degree..."><?php echo htmlspecialchars($profile['education'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group" style="background: rgba(241, 245, 249, 0.5); padding: 1.5rem; border-radius: 8px; border: 1px dashed #cbd5e1;">
                        <label class="form-label">Resume / CV</label>
                        <?php if(!empty($profile['resume_path'])): ?>
                            <div style="margin-bottom: 0.5rem; font-size: 0.9rem;">
                                Current: <a href="../uploads/<?php echo $profile['resume_path']; ?>" target="_blank" style="color: var(--primary);">View Resume</a>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="resume" class="form-control" style="border: none; background: transparent; padding: 0;">
                        <small style="color: var(--text-muted);">Upload PDF or Docx</small>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
