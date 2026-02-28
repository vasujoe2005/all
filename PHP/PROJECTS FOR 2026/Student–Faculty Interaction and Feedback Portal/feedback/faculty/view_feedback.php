<?php
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php';
requireRole('faculty');

$user_id = $_SESSION['user_id'];

// Fetch Feedback
$sql = "SELECT f.*, u.full_name as student_name 
        FROM feedback f 
        LEFT JOIN users u ON f.student_id = u.id 
        WHERE f.faculty_id = $user_id 
        ORDER BY f.created_at DESC";
$feedback_list = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Feedback</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/faculty_nav.php'; ?>

    <div class="container">
        <h2>Feedback Received</h2>
        <br>
        
        <?php if($feedback_list->num_rows > 0): ?>
            <div class="dashboard-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
                <?php while($f = $feedback_list->fetch_assoc()): ?>
                    <div class="glass-panel" style="padding: 1.5rem; display: flex; flex-direction: column;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                            <div>
                                <strong style="font-size: 1.1em; color: var(--primary);">
                                    <?php echo ($f['is_anonymous'] == 1) ? 'Anonymous Student' : ($f['student_name'] ? htmlspecialchars($f['student_name']) : 'Unknown Student'); ?>
                                </strong>
                                <br>
                                <span style="font-size: 0.8em; color: var(--text-muted);">
                                    <?php echo date('M d, Y', strtotime($f['created_at'])); ?>
                                </span>
                            </div>
                            <div style="color: #f59e0b; font-weight: bold; font-size: 1.25rem;">
                                <?php echo $f['rating']; ?> ★
                            </div>
                        </div>
                        <p style="flex-grow: 1; color: #334155; font-style: italic;">
                            "<?php echo htmlspecialchars($f['comments']); ?>"
                        </p>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p>No feedback received yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>
