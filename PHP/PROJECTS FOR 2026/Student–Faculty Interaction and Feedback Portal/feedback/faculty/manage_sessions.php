<?php
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php';
requireRole('faculty');

$user_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

// Handle Create Session
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    if ($_POST['action'] == 'create') {
        $title = sanitize($conn, $_POST['title']);
        $desc = sanitize($conn, $_POST['description']);
        $start = $_POST['start_date'];
        $end = $_POST['end_date'];
        $questions = $_POST['questions']; // Array of questions
        $types = $_POST['types']; // Array of types

        // Validation
        $current_time = date('Y-m-d H:i:s');
        if (strtotime($start) < strtotime($current_time)) {
             $error_msg = "Start date cannot be in the past. Current Time: " . $current_time;
        } elseif (strtotime($end) <= strtotime($start)) {
             $error_msg = "End date must be after the start date.";
        } else {
            $conn->begin_transaction();
            try {
                $stmt = $conn->prepare("INSERT INTO feedback_sessions (faculty_id, title, description, start_date, end_date) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("issss", $user_id, $title, $desc, $start, $end);
                $stmt->execute();
                $session_id = $conn->insert_id;

                $q_stmt = $conn->prepare("INSERT INTO session_questions (session_id, question_text, question_type) VALUES (?, ?, ?)");
                
                for ($i = 0; $i < count($questions); $i++) {
                    $q_text = sanitize($conn, $questions[$i]);
                    $q_type = sanitize($conn, $types[$i]);
                    if (!empty($q_text)) {
                        $q_stmt->bind_param("iss", $session_id, $q_text, $q_type);
                        $q_stmt->execute();
                    }
                }
                
                $conn->commit();
                $success_msg = "Session created successfully!";
            } catch (Exception $e) {
                $conn->rollback();
                $error_msg = "Error creating session: " . $e->getMessage();
            }
        }
    }
}

// Fetch Sessions
$sessions = $conn->query("SELECT *, (NOW() BETWEEN start_date AND end_date) as is_now_active FROM feedback_sessions WHERE faculty_id = $user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Feedback Sessions</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/faculty_nav.php'; ?>

    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2>Feedback Sessions</h2>
            <button onclick="document.getElementById('create-modal').style.display='flex'" class="btn btn-primary"><i class="fas fa-plus"></i> New Session</button>
        </div>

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

        <?php if($sessions->num_rows > 0): ?>
            <div class="dashboard-grid" style="grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));">
                <?php while($s = $sessions->fetch_assoc()): ?>
                    <div class="glass-panel" style="padding: 1.5rem; display: flex; flex-direction: column;">
                        <h3 style="color: var(--primary);"><?php echo htmlspecialchars($s['title']); ?></h3>
                        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">
                            <?php echo date('M d, H:i', strtotime($s['start_date'])); ?> - <?php echo date('M d, H:i', strtotime($s['end_date'])); ?>
                        </p>
                        <p style="margin-bottom: 1.5rem; flex-grow: 1;"><?php echo htmlspecialchars($s['description']); ?></p>
                        
                        <div style="display: flex; gap: 0.5rem; margin-top: auto;">
                            <!-- Edit would go here -->
                             <a href="session_results.php?id=<?php echo $s['id']; ?>" class="btn btn-primary" style="flex: 1; text-align: center;">Results</a>
                             <a href="edit_session.php?id=<?php echo $s['id']; ?>" class="btn btn-secondary" style="flex: 1; text-align: center;">Edit</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p style="color: var(--text-muted);">No feedback sessions created yet.</p>
        <?php endif; ?>
    </div>

    <!-- Create Session Modal -->
    <div id="create-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); align-items: center; justify-content: center; z-index: 1000;">
        <div class="glass-panel" style="width: 90%; max-width: 700px; padding: 2rem; max-height: 90vh; overflow-y: auto;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem;">
                <h3>Create New Session</h3>
                <button onclick="document.getElementById('create-modal').style.display='none'" style="background: none; border: none; color: white; cursor: pointer; font-size: 1.5rem;">&times;</button>
            </div>
            
            <form method="POST">
                <input type="hidden" name="action" value="create">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <div class="form-group" style="flex: 1;">
                        <label>Start Date</label>
                        <input type="datetime-local" name="start_date" class="form-control" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>End Date</label>
                        <input type="datetime-local" name="end_date" class="form-control" required>
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Questions</label>
                    <div id="questions-container">
                        <div class="question-row" style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem;">
                            <input type="text" name="questions[]" class="form-control" placeholder="Question 1" required>
                            <select name="types[]" class="form-control" style="width: 120px;">
                                <option value="text">Text</option>
                                <option value="rating">Rating</option>
                            </select>
                        </div>
                    </div>
                    <button type="button" onclick="addQuestion()" class="btn btn-secondary" style="font-size: 0.8rem; margin-top: 0.5rem;"><i class="fas fa-plus"></i> Add Question</button>
                </div>

                <div style="text-align: right;">
                    <button type="submit" class="btn btn-primary">Create Session</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function addQuestion() {
            const container = document.getElementById('questions-container');
            const row = document.createElement('div');
            row.className = 'question-row';
            row.style.cssText = 'display: flex; gap: 0.5rem; margin-bottom: 0.5rem;';
            row.innerHTML = `
                <input type="text" name="questions[]" class="form-control" placeholder="New Question" required>
                <select name="types[]" class="form-control" style="width: 120px;">
                    <option value="text">Text</option>
                    <option value="rating">Rating</option>
                </select>
                <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; color: var(--danger); cursor: pointer;"><i class="fas fa-trash"></i></button>
            `;
            container.appendChild(row);
        }
    </script>
</body>
</html>
