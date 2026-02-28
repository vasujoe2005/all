<?php
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php';
requireRole('faculty');

$user_id = $_SESSION['user_id'];
$success_msg = '';

// Handle Reply
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reply_content'])) {
    $query_id = (int) $_POST['query_id'];
    $reply = sanitize($conn, $_POST['reply_content']);
    $attachment_path = NULL;

    // Handle File Upload
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
        $upload_dir = '../uploads/';
        $file_name = time() . '_' . basename($_FILES['attachment']['name']);
        $target_file = $upload_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Allow certain file formats
        $allowed_types = array("jpg", "png", "jpeg", "gif", "pdf", "docx");
        
        if (in_array($imageFileType, $allowed_types) && $_FILES['attachment']['size'] < 5000000) { // 5MB limit
            if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target_file)) {
                $attachment_path = 'uploads/' . $file_name;
            } else {
                $error_msg = "Error uploading file.";
            }
        } else {
            $error_msg = "Invalid file type or size (Max 5MB).";
        }
    }

    if (!isset($error_msg)) {
        // 1. Insert Response
        $stmt = $conn->prepare("INSERT INTO responses (query_id, faculty_id, response_text, attachment) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $query_id, $user_id, $reply, $attachment_path);
        
        if ($stmt->execute()) {
            // 2. Update Query Status
            $conn->query("UPDATE queries SET status = 'answered' WHERE id = $query_id");
            $success_msg = "Response sent successfully!";
        } else {
            $error_msg = "Error sending response.";
        }
    }
}

// Fetch Queries (Assigned to this faculty or General if we wanted, but sticking to assigned for now)
// We also fetch the student name
$sql = "SELECT q.*, u.full_name as student_name 
        FROM queries q 
        JOIN users u ON q.student_id = u.id 
        WHERE q.faculty_id = $user_id 
        ORDER BY FIELD(q.status, 'pending', 'answered', 'closed'), q.created_at DESC";
$queries = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Queries</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .reply-box {
            display: none;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px dashed var(--border);
        }
    </style>
</head>
<body>
    <?php include '../includes/faculty_nav.php'; ?>

    <div class="container">
        <h2>Student Queries</h2>
        <br>

        <?php if($success_msg): ?>
            <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                <?php echo $success_msg; ?>
            </div>
        <?php endif; ?>
        
        <?php if($queries->num_rows > 0): ?>
            <?php while($q = $queries->fetch_assoc()): ?>
                <div class="query-card shadow-sm">
                    <div class="query-header">
                        <div>
                            <strong><?php echo htmlspecialchars($q['subject']); ?></strong>
                            <br>
                            <span style="font-size: 0.9em; color: var(--text-muted);">
                                From: <?php echo htmlspecialchars($q['student_name']); ?> 
                                | Date: <?php echo date('M d, Y', strtotime($q['created_at'])); ?>
                            </span>
                        </div>
                        <div>
                            <span class="status-badge status-<?php echo $q['status']; ?>">
                                <?php echo ucfirst($q['status']); ?>
                            </span>
                        </div>
                    </div>
                    <p style="margin-bottom: 1rem;"><?php echo nl2br(htmlspecialchars($q['message'])); ?></p>
                    
                    <!-- View Previous Responses -->
                     <?php
                        $q_id = $q['id'];
                        $resp_sql = "SELECT response_text, created_at FROM responses WHERE query_id = $q_id ORDER BY created_at ASC";
                        $responses = $conn->query($resp_sql);
                        if($responses->num_rows > 0) {
                            echo '<div style="background: rgba(0,0,0,0.2); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border: 1px solid var(--border);"><strong style="color: var(--primary);">Previous Responses:</strong>';
                            while($r = $responses->fetch_assoc()) {
                                echo '<p style="font-size: 0.95em; margin-top:0.5rem; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;">' . htmlspecialchars($r['response_text']) . '</p>';
                            }
                            echo '</div>';
                        }
                    ?>

                    <button onclick="toggleReply(<?php echo $q['id']; ?>)" class="btn btn-secondary" style="font-size: 0.9rem;">
                        <i class="fas fa-reply"></i> Reply
                    </button>

                    <div id="reply-box-<?php echo $q['id']; ?>" class="reply-box">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <input type="hidden" name="query_id" value="<?php echo $q['id']; ?>">
                            <div class="form-group">
                                <label>Your Response</label>
                                <textarea name="reply_content" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="form-group">
                                <label>Attach File (Image/PDF)</label>
                                <input type="file" name="attachment" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary" style="font-size: 0.9rem;">Send Response</button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No queries assigned to you yet.</p>
        <?php endif; ?>
    </div>

    <script>
        function toggleReply(id) {
            var box = document.getElementById('reply-box-' + id);
            if (box.style.display === 'block') {
                box.style.display = 'none';
            } else {
                box.style.display = 'block';
            }
        }
    </script>
</body>
</html>
