<?php
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php';
requireRole('student');

$user_id = $_SESSION['user_id'];

// Fetch queries with responses
$sql = "SELECT q.*, u.full_name as faculty_name 
        FROM queries q 
        LEFT JOIN users u ON q.faculty_id = u.id 
        WHERE q.student_id = $user_id 
        ORDER BY q.created_at DESC";
$queries = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Queries</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/student_nav.php'; ?>

    <div class="container">
        <h2>My Queries</h2>
        <br>
        
        <?php if($queries->num_rows > 0): ?>
            <?php while($q = $queries->fetch_assoc()): ?>
                <div class="query-card shadow-sm">
                    <div class="query-header">
                        <div>
                            <strong><?php echo htmlspecialchars($q['subject']); ?></strong>
                            <br>
                            <span style="font-size: 0.9em; color: var(--text-muted);">
                                To: <?php echo $q['faculty_name'] ? htmlspecialchars($q['faculty_name']) : 'General'; ?> 
                                | Date: <?php echo date('M d, Y', strtotime($q['created_at'])); ?>
                            </span>
                        </div>
                        <div>
                            <span class="status-badge status-<?php echo $q['status']; ?>">
                                <?php echo ucfirst($q['status']); ?>
                            </span>
                        </div>
                    </div>
                    <p><?php echo nl2br(htmlspecialchars($q['message'])); ?></p>
                    
                    <div style="margin-top: 1.5rem; background: rgba(0,0,0,0.2); padding: 1rem; border-radius: 0.5rem; border: 1px solid var(--border);">
                        <h4 style="margin-bottom: 0.5rem; color: var(--primary);">Responses</h4>
                        <?php
                        $q_id = $q['id'];
                        $resp_sql = "SELECT r.*, u.full_name as responder_name 
                                     FROM responses r 
                                     JOIN users u ON r.faculty_id = u.id 
                                     WHERE r.query_id = $q_id 
                                     ORDER BY r.created_at ASC";
                        $responses = $conn->query($resp_sql);
                        
                        if($responses->num_rows > 0):
                            while($r = $responses->fetch_assoc()):
                        ?>
                            <div style="border-top: 1px solid var(--border); padding-top: 0.5rem; margin-top: 0.5rem;">
                                <div style="display: flex; justify-content: space-between; font-size: 0.9em; margin-bottom: 0.25rem;">
                                    <strong><?php echo htmlspecialchars($r['responder_name']); ?></strong>
                                    <span style="color: var(--text-muted);"><?php echo date('M d, H:i', strtotime($r['created_at'])); ?></span>
                                </div>
                                <p><?php echo nl2br(htmlspecialchars($r['response_text'])); ?></p>
                                <?php if(!empty($r['attachment'])): ?>
                                    <div style="margin-top: 0.5rem;">
                                        <?php 
                                            $ext = pathinfo($r['attachment'], PATHINFO_EXTENSION);
                                            if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif'])):
                                        ?>
                                            <a href="../<?php echo $r['attachment']; ?>" target="_blank">
                                                <img src="../<?php echo $r['attachment']; ?>" style="max-width: 200px; border-radius: 0.5rem; border: 1px solid #e2e8f0;">
                                            </a>
                                        <?php else: ?>
                                            <a href="../<?php echo $r['attachment']; ?>" target="_blank" class="btn btn-secondary" style="font-size: 0.8rem; padding: 0.25rem 0.5rem;">
                                                <i class="fas fa-paperclip"></i> View Attachment
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php 
                            endwhile;
                        else:
                        ?>
                            <p style="color: var(--text-muted); font-style: italic;">No responses yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>You haven't posted any queries yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>
