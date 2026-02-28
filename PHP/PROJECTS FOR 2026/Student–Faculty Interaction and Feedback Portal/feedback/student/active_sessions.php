<?php
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php';
requireRole('student');

$user_id = $_SESSION['user_id'];
$now = date('Y-m-d H:i:s');

// Fetch Active Sessions
// Check if user has already responded
$sql = "SELECT s.* 
        FROM feedback_sessions s 
        WHERE s.start_date <= '$now' AND s.end_date >= '$now' 
        AND s.id NOT IN (SELECT session_id FROM session_responses WHERE student_id = $user_id)
        ORDER BY s.end_date ASC";
$active_sessions = $conn->query($sql);
// Debugging (Uncomment if needed)
// echo "Current Time: " . $now . "<br>";
// echo "Query: " . $sql;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Active Feedback Sessions</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/student_nav.php'; ?>

    <div class="container">
        <h2>Active Feedback Sessions</h2>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Participate in live feedback sessions requested by your faculty.</p>

        <?php if(isset($_GET['success'])): ?>
            <div style="background: rgba(34, 197, 94, 0.2); color: #4ade80; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border: 1px solid rgba(34, 197, 94, 0.3);">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>
        <?php if(isset($_GET['error'])): ?>
            <div style="background: rgba(239, 68, 68, 0.2); color: #fca5a5; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border: 1px solid rgba(239, 68, 68, 0.3);">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <?php if($active_sessions->num_rows > 0): ?>
            <div class="dashboard-grid">
                <?php while($s = $active_sessions->fetch_assoc()): ?>
                    <div class="glass-panel" style="padding: 2rem; border-left: 4px solid var(--primary);">
                        <h3><?php echo htmlspecialchars($s['title']); ?></h3>
                        <p style="margin: 0.5rem 0 1rem 0;"><?php echo htmlspecialchars($s['description']); ?></p>
                        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">
                            <i class="fas fa-clock"></i> Closes on <?php echo date('M d, H:i', strtotime($s['end_date'])); ?>
                        </p>
                        <a href="take_session.php?id=<?php echo $s['id']; ?>" class="btn btn-primary">Start Session</a>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p>No active sessions available for you at the moment.</p>
        <?php endif; ?>
    </div>
</body>
</html>
