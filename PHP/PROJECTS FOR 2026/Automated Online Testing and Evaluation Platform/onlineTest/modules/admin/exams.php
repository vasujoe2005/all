<?php
require_once '../../config/db.php';
require_once 'layout/header.php';

$message = '';
$error = '';

// Handle Exam Creation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_exam'])) {
    $title = cleanInput($_POST['title']);
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    
    if (empty($title) || empty($start_time) || empty($end_time)) {
        $error = "All fields are required.";
    } else {
        // Calculate Duration
        $start = strtotime($start_time);
        $end = strtotime($end_time);
        $duration = ($end - $start) / 60; // Minutes

        if ($duration <= 0) {
            $error = "End time must be after start time.";
        } else {
             // Total marks starts at 0 and grows as questions are added
            $total_marks = 0;
            
            $stmt = $pdo->prepare("INSERT INTO exams (title, duration_minutes, total_marks, start_time, end_time, created_by) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$title, $duration, $total_marks, $start_time, $end_time, $_SESSION['user_id']])) {
                $message = "Exam created successfully. Duration calculated: $duration mins.";
            } else {
                $error = "Failed to create exam.";
            }
        }
    }
}
?>

<div class="container" style="max-width: 100%; padding: 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Manage Exams</h1>
    </div>

    <?php if($message): ?>
        <div style="background: rgba(81, 207, 102, 0.2); color: #51cf66; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;"><?php echo $message; ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div style="background: rgba(255, 107, 107, 0.2); color: #ff6b6b; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Create Exam Form -->
    <div class="glass-panel" style="margin-bottom: 2rem;">
        <h3 style="margin-bottom: 1.5rem;">Create New Exam</h3>
        <form method="POST" action="">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Exam Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. JEE Main Mock Test 1" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Start Time</label>
                    <input type="datetime-local" name="start_time" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">End Time</label>
                    <input type="datetime-local" name="end_time" class="form-control" required>
                </div>
            </div>
            
            <button type="submit" name="create_exam" class="btn btn-primary" style="margin-top: 1rem;">Create Exam</button>
        </form>
    </div>

    <!-- Exam List -->
    <div class="glass-panel">
        <h3 style="margin-bottom: 1.5rem;">All Exams</h3>
        <table style="width: 100%; text-align: left; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="padding: 1rem;">ID</th>
                    <th style="padding: 1rem;">Title</th>
                    <th style="padding: 1rem;">Timings</th>
                    <th style="padding: 1rem;">Status</th>
                    <th style="padding: 1rem;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM exams ORDER BY created_at DESC");
                while($exam = $stmt->fetch()):
                ?>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <td style="padding: 1rem; color: var(--text-muted);">#<?php echo $exam['id']; ?></td>
                    <td style="padding: 1rem; font-weight: 500;"><?php echo htmlspecialchars($exam['title']); ?></td>
                    <td style="padding: 1rem; font-size: 0.9rem; color: var(--text-muted);">
                        Starts: <?php echo date('d M Y H:i', strtotime($exam['start_time'])); ?><br>
                        Ends: <?php echo date('d M Y H:i', strtotime($exam['end_time'])); ?>
                    </td>
                    <td style="padding: 1rem;">
                        <?php if($exam['is_active']): ?>
                            <span style="color: #51cf66;">Active</span>
                        <?php else: ?>
                            <span style="color: #ff6b6b;">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 1rem;">
                        <a href="add_questions.php?exam_id=<?php echo $exam['id']; ?>" class="btn-outline" style="padding: 0.25rem 0.75rem; font-size: 0.85rem; margin-right: 0.5rem;">Add Questions</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
