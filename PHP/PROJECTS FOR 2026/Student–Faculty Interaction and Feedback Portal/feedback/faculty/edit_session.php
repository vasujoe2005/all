<?php
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php';
requireRole('faculty');

$session_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($session_id == 0) {
    header("Location: manage_sessions.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

// Check ownership
$check = $conn->query("SELECT * FROM feedback_sessions WHERE id = $session_id AND faculty_id = $user_id");
if($check->num_rows == 0) die("Session not found or access denied.");
$session = $check->fetch_assoc();

// Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = sanitize($conn, $_POST['title']);
    $desc = sanitize($conn, $_POST['description']);
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];

    // Validation
    if (strtotime($end) <= strtotime($start)) {
         $error_msg = "End date must be after start date.";
    } else {
        $stmt = $conn->prepare("UPDATE feedback_sessions SET title=?, description=?, start_date=?, end_date=? WHERE id=?");
        $stmt->bind_param("ssssi", $title, $desc, $start, $end, $session_id);
        
        if ($stmt->execute()) {
            $success_msg = "Session updated successfully.";
            // Update local object
            $session['title'] = $title;
            $session['description'] = $desc;
            $session['start_date'] = $start;
            $session['end_date'] = $end;
        } else {
            $error_msg = "Error updating session.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Session: <?php echo htmlspecialchars($session['title']); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/faculty_nav.php'; ?>

    <div class="container" style="max-width: 800px;">
        <div style="margin-bottom: 2rem;">
            <a href="manage_sessions.php" class="btn btn-secondary">&larr; Back to Sessions</a>
        </div>

        <div class="glass-panel" style="padding: 2.5rem;">
            <h2 style="margin-bottom: 1.5rem; color: var(--primary);">Edit Session Details</h2>
            
            <?php if($success_msg): ?>
                <div style="background: rgba(34, 197, 94, 0.2); color: #4ade80; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border: 1px solid rgba(34, 197, 94, 0.3);">
                    <?php echo $success_msg; ?>
                </div>
            <?php endif; ?>
            <?php if($error_msg): ?>
                <div style="background: rgba(239, 68, 68, 0.2); color: #fca5a5; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border: 1px solid rgba(239, 68, 68, 0.3);">
                    <?php echo $error_msg; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($session['title']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($session['description']); ?></textarea>
                </div>
                <div style="display: flex; gap: 1.5rem;">
                    <div class="form-group" style="flex: 1;">
                        <label>Start Date</label>
                        <input type="datetime-local" name="start_date" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($session['start_date'])); ?>" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>End Date</label>
                        <input type="datetime-local" name="end_date" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($session['end_date'])); ?>" required>
                    </div>
                </div>
                
                <div style="margin-top: 1rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.1);">
                     <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">* To modify questions, please delete this session and create a new one to ensure data integrity.</p>
                     <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
