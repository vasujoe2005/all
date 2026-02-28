<?php
require_once '../../config/db.php';
require_once 'layout/header.php';

// Fetch specific admin stats using PDO
$totalExams = $pdo->query("SELECT COUNT(*) FROM exams")->fetchColumn();
$activeExams = $pdo->query("SELECT COUNT(*) FROM exams WHERE is_active = 1")->fetchColumn();
$totalStudents = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
?>

<div class="container" style="max-width: 100%; padding: 0;">
    <h1>Admin Overview</h1>
    <p style="color: var(--text-muted); margin-bottom: 2rem;">Welcome back, <?php echo $_SESSION['user_name']; ?></p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <!-- Stats Cards -->
        <div class="glass-panel">
            <h3 style="font-size: 1rem; color: var(--text-muted); margin-bottom: 0.5rem;">Total Exams</h3>
            <div style="font-size: 2.5rem; font-weight: 700; color: var(--primary);"><?php echo $totalExams; ?></div>
        </div>
        <div class="glass-panel">
            <h3 style="font-size: 1rem; color: var(--text-muted); margin-bottom: 0.5rem;">Active Exams</h3>
            <div style="font-size: 2.5rem; font-weight: 700; color: var(--secondary);"><?php echo $activeExams; ?></div>
        </div>
        <div class="glass-panel">
            <h3 style="font-size: 1rem; color: var(--text-muted); margin-bottom: 0.5rem;">Total Students</h3>
            <div style="font-size: 2.5rem; font-weight: 700; color: var(--accent);"><?php echo $totalStudents; ?></div>
        </div>
    </div>

    <div class="glass-panel">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2>Recent Exams</h2>
            <a href="exams.php" class="btn btn-primary">Create New Exam</a>
        </div>
        
        <table style="width: 100%; text-align: left; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="padding: 1rem; color: var(--text-muted);">Title</th>
                    <th style="padding: 1rem; color: var(--text-muted);">Date</th>
                    <th style="padding: 1rem; color: var(--text-muted);">Duration</th>
                    <th style="padding: 1rem; color: var(--text-muted);">Status</th>
                    <th style="padding: 1rem; color: var(--text-muted);">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM exams ORDER BY created_at DESC LIMIT 5");
                while($exam = $stmt->fetch()):
                ?>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <td style="padding: 1rem; font-weight: 500;"><?php echo htmlspecialchars($exam['title']); ?></td>
                    <td style="padding: 1rem; color: var(--text-muted);"><?php echo date('M d, Y', strtotime($exam['start_time'])); ?></td>
                    <td style="padding: 1rem;"><?php echo $exam['duration_minutes']; ?> mins</td>
                    <td style="padding: 1rem;">
                        <span style="display: inline-block; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.85rem; background: <?php echo $exam['is_active'] ? 'rgba(81, 207, 102, 0.2); color: #51cf66' : 'rgba(255, 107, 107, 0.2); color: #ff6b6b'; ?>">
                            <?php echo $exam['is_active'] ? 'Active' : 'Inactive'; ?>
                        </span>
                    </td>
                    <td style="padding: 1rem;">
                        <a href="add_questions.php?exam_id=<?php echo $exam['id']; ?>" class="btn-outline" style="padding: 0.25rem 0.75rem; font-size: 0.85rem;">Questions</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php if($stmt->rowCount() == 0): ?>
            <div style="text-align: center; padding: 2rem; color: var(--text-muted);">No exams found.</div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
