<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'candidate') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db_connect.php';
$user_id = $_SESSION['user_id'];

// Fetch Applications
$applications = $conn->query("SELECT applications.*, jobs.title, jobs.location, jobs.salary 
                              FROM applications 
                              JOIN jobs ON applications.job_id = jobs.id 
                              WHERE applications.candidate_id = $user_id 
                              ORDER BY applied_at DESC");

// Fetch Upcoming Interviews
$interviews = $conn->query("SELECT interviews.*, jobs.title, users.name as interviewer_name
                            FROM interviews 
                            JOIN applications ON interviews.application_id = applications.id 
                            JOIN jobs ON applications.job_id = jobs.id
                            LEFT JOIN users ON interviews.interviewer_id = users.id
                            WHERE applications.candidate_id = $user_id 
                            AND interviews.scheduled_at >= NOW()
                            ORDER BY interviews.scheduled_at ASC");
?>
<?php include '../includes/header.php'; ?>

<section class="section">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2>My <span class="text-gradient">Dashboard</span></h2>
            <div style="display: flex; gap: 1rem;">
                <a href="../jobs.php" class="btn btn-primary">Find Jobs</a>
                <a href="profile.php" class="btn btn-secondary">Edit Profile</a>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 3fr 1fr; gap: 2rem;">
            <!-- Applications List -->
            <div>
                <h3 style="margin-bottom: 1.5rem;">My Applications</h3>
                <div class="glass-panel">
                    <?php if ($applications->num_rows > 0): ?>
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <th style="text-align: left; padding: 1.5rem;">Job Role</th>
                                    <th style="text-align: left; padding: 1.5rem;">Applied Date</th>
                                    <th style="text-align: left; padding: 1.5rem;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $applications->fetch_assoc()): ?>
                                    <tr style="border-bottom: 1px solid #f8fafc;">
                                        <td style="padding: 1.5rem;">
                                            <div style="font-weight: 600;"><?php echo htmlspecialchars($row['title']); ?></div>
                                            <div style="font-size: 0.875rem; color: var(--text-muted);"><?php echo htmlspecialchars($row['location']); ?></div>
                                        </td>
                                        <td style="padding: 1.5rem; color: var(--text-muted);">
                                            <?php echo date('M d, Y', strtotime($row['applied_at'])); ?>
                                        </td>
                                        <td style="padding: 1.5rem;">
                                            <?php 
                                                $status_class = 'badge-blue';
                                                if($row['status'] == 'Shortlisted') $status_class = 'badge-purple';
                                                if($row['status'] == 'Hired') $status_class = 'badge-green';
                                                if($row['status'] == 'Rejected') $status_class = 'badge-red'; 
                                            ?>
                                            <div style="display: flex; align-items: center; gap: 1rem;">
                                                <span class="badge <?php echo $status_class; ?>"><?php echo $row['status']; ?></span>
                                                <a href="view_letter.php?id=<?php echo $row['id']; ?>" target="_blank" style="color: var(--text-muted); font-size: 0.85rem; text-decoration: none; display: flex; align-items: center;">
                                                    <i class="fa-solid fa-file-pdf" style="margin-right: 0.3rem;"></i> Letter
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div style="padding: 3rem; text-align: center;">
                            <div style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;">
                                <i class="fa-solid fa-folder-open"></i>
                            </div>
                            <p style="color: var(--text-muted);">You haven't applied to any jobs yet.</p>
                            <a href="../jobs.php" style="color: var(--primary); font-weight: 600;">Start applying now &rarr;</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Profile Overview / Suggested -->
            <div>
                <div class="glass-panel" style="padding: 1.5rem; margin-bottom: 1.5rem;">
                    <h4 style="margin-bottom: 1rem;">My Profile Status</h4>
                    <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: #e0e7ff; color: var(--primary); display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                           <i class="fa-solid fa-user"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600;"><?php echo $_SESSION['name']; ?></div>
                            <?php 
                                $check_profile = $conn->query("SELECT skills, resume_path FROM profiles WHERE user_id = $user_id")->fetch_assoc();
                                if (!empty($check_profile['skills']) || !empty($check_profile['resume_path'])) {
                                    echo '<a href="profile.php" style="font-size: 0.875rem; color: var(--text-muted);">View Profile</a>';
                                } else {
                                    echo '<a href="profile.php" style="font-size: 0.875rem; color: var(--text-muted);">Complete your profile</a>';
                                }
                            ?>
                        </div>
                    </div>
                </div>

                <div class="glass-panel" style="padding: 1.5rem; margin-bottom: 1.5rem;">
                    <h4 style="margin-bottom: 1rem;">Upcoming Interviews</h4>
                    <?php if ($interviews->num_rows > 0): ?>
                        <?php while($int = $interviews->fetch_assoc()): ?>
                            <div style="margin-bottom: 1rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 1rem; last-child: border-bottom: none;">
                                <div style="font-weight: 500; margin-bottom: 0.25rem;">
                                    <?php echo htmlspecialchars($int['title']); ?>
                                </div>
                                <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;">
                                    <i class="fa-solid fa-calendar"></i> <?php echo date('M d, h:i A', strtotime($int['scheduled_at'])); ?>
                                </div>
                                <div style="font-size: 0.85rem;">
                                    <span class="badge badge-purple"><?php echo $int['mode']; ?></span>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p style="color: var(--text-muted); font-size: 0.9rem;">No interviews scheduled.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
