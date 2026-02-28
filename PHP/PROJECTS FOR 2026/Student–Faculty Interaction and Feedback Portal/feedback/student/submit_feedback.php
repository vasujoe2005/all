<?php
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php';
requireRole('student');

$success_msg = '';
$error_msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_SESSION['user_id'];
    $faculty_id = !empty($_POST['faculty_id']) ? sanitize($conn, $_POST['faculty_id']) : 'NULL';
    $comments = sanitize($conn, $_POST['comments']);
    $rating = (int) $_POST['rating'];
    $is_anon = isset($_POST['anonymous']) ? 1 : 0;

    // Check for duplicate feedback
    $check_sql = "SELECT id FROM feedback WHERE student_id = $student_id AND faculty_id " . ($faculty_id == 'NULL' ? "IS NULL" : "= $faculty_id");
    $check = $conn->query($check_sql);

    if ($check->num_rows > 0) {
        $error_msg = "You have already submitted feedback for this faculty member.";
    } else {
        $sql = "INSERT INTO feedback (student_id, faculty_id, comments, rating, is_anonymous) VALUES ($student_id, $faculty_id, '$comments', $rating, $is_anon)";
        
        if ($conn->query($sql) === TRUE) {
            $success_msg = "Feedback submitted successfully!";
        } else {
            $error_msg = "Error submitting feedback: " . $conn->error;
        }
    }
}

// Fetch Faculty
$faculty_result = $conn->query("SELECT id, full_name FROM users WHERE role = 'faculty'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/student_nav.php'; ?>

    <div class="container">
        <div class="glass-panel" style="max-width: 800px; margin: 0 auto; padding: 2rem;">
            <h2 style="margin-bottom: 1.5rem;">Submit Feedback</h2>
            <p style="margin-bottom: 2rem; color: var(--text-muted);">Your feedback helps us improve the learning experience. Honest communication is encouraged.</p>
            
            <?php if($success_msg): ?>
                <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                    <?php echo $success_msg; ?>
                </div>
            <?php endif; ?>

            <?php if($error_msg): ?>
                <div style="background: #fee2e2; color: var(--danger); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                    <?php echo $error_msg; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Select Faculty (Optional)</label>
                    <select name="faculty_id" class="form-control">
                        <option value="">-- General / Department Feedback --</option>
                        <?php while($row = $faculty_result->fetch_assoc()): ?>
                            <option value="<?php echo $row['id']; ?>"><?php echo $row['full_name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Rating</label>
                    <div style="font-size: 1.5rem; color: #f59e0b;">
                        <!-- Simple Radio impl for logic -->
                        <label><input type="radio" name="rating" value="5" required> 5 - Excellent</label><br>
                        <label><input type="radio" name="rating" value="4"> 4 - Very Good</label><br>
                        <label><input type="radio" name="rating" value="3"> 3 - Good</label><br>
                        <label><input type="radio" name="rating" value="2"> 2 - Fair</label><br>
                        <label><input type="radio" name="rating" value="1"> 1 - Poor</label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Comments / Suggestions</label>
                    <textarea name="comments" class="form-control" rows="5" placeholder="Share your thoughts..." required></textarea>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" name="anonymous" value="1" style="width: auto; margin-right: 0.5rem;"> 
                        Submit Anonymously
                    </label>
                    <small style="color: var(--text-muted);">If checked, your name will not be linked to this feedback.</small>
                </div>

                <div style="text-align: right;">
                    <button type="submit" class="btn btn-primary">Submit Feedback</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
