<?php
require_once '../../config/db.php';
require_once 'layout/header.php';

$now = date('Y-m-d H:i:s');
?>

<div class="container">
    <h1 style="margin-bottom: 2rem;">Available Exams</h1>

    <div style="display: grid; gap: 1.5rem;">
        <?php
        $stmt = $pdo->prepare("SELECT * FROM exams WHERE is_active = 1 ORDER BY start_time ASC");
        $stmt->execute();
        $exams = $stmt->fetchAll();

        foreach($exams as $exam):
            // Check submission
            $check = $pdo->prepare("SELECT * FROM exam_attempts WHERE user_id = ? AND exam_id = ?");
            $check->execute([$_SESSION['user_id'], $exam['id']]);
            $attempt = $check->fetch();
            $status = 'Upcoming';
            $btnText = 'Wait';
            $btnClass = 'btn-outline';
            $canStart = false;

            if ($attempt && $attempt['status'] == 'completed') {
                $status = 'Completed';
                if ($now > $exam['end_time']) {
                     // Results open
                     $btnText = 'View Result';
                     $btnClass = 'btn-outline';
                     $canStart = true;
                     $link = "view_result.php?exam_id=" . $exam['id'];
                } else {
                     $btnText = 'Result Pending';
                     $btnClass = 'btn-outline';
                     $canStart = false; // Cannot view yet
                }
            } elseif ($attempt && $attempt['status'] == 'ongoing') {
                $status = 'Resume';
                $canStart = true;
                $btnText = 'Resume Exam';
                $btnClass = 'btn-primary';
                $link = "instructions.php?exam_id=" . $exam['id'];
            } else {
                if ($now >= $exam['start_time'] && $now <= $exam['end_time']) {
                    $status = 'Live';
                    $canStart = true;
                    $btnText = 'Start Exam';
                    $btnClass = 'btn-primary';
                    $link = "instructions.php?exam_id=" . $exam['id'];
                } elseif ($now > $exam['end_time']) {
                    $status = 'Expired';
                    $btnText = 'Missed';
                    $canStart = false;
                } else {
                    $link = "#"; // Upcoming
                }
            }
        ?>
        <div class="glass-panel" style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($exam['title']); ?></h2>
                <div style="color: var(--text-muted); font-size: 0.9rem;">
                    <span>Duration: <?php echo $exam['duration_minutes']; ?> mins</span> | 
                    <span>Marks: <?php echo $exam['total_marks']; ?></span>
                </div>
                <div style="margin-top: 0.5rem; font-size: 0.9rem;">
                    Time Window: <?php echo date('d M H:i', strtotime($exam['start_time'])); ?> - <?php echo date('d M H:i', strtotime($exam['end_time'])); ?>
                </div>
            </div>
            
            <div style="text-align: right;">
                <div style="margin-bottom: 0.5rem; font-weight: 600; color: <?php echo ($status=='Live')?'#51cf66':'var(--text-muted)'; ?>">
                    <?php echo $status; ?>
                </div>
                <?php if ($canStart): ?>
                    <a href="<?php echo $link; ?>" class="btn <?php echo $btnClass; ?>"><?php echo $btnText; ?></a>
                <?php else: ?>
                    <button class="btn <?php echo $btnClass; ?>" disabled style="opacity: 0.5; cursor: not-allowed;"><?php echo $btnText; ?></button>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        
        <?php if(count($exams) == 0): ?>
            <div style="text-align: center; color: var(--text-muted);">No active exams found.</div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
