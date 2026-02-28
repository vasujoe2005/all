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
    $subject = sanitize($conn, $_POST['subject']);
    $message = sanitize($conn, $_POST['message']);

    $sql = "INSERT INTO queries (student_id, faculty_id, subject, message) VALUES ('$student_id', $faculty_id, '$subject', '$message')";
    
    if ($conn->query($sql) === TRUE) {
        $success_msg = "Query posted successfully!";
    } else {
        $error_msg = "Error posting query: " . $conn->error;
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
    <title>Post Query</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/student_nav.php'; ?>

    <div class="container">
        <div class="glass-panel" style="max-width: 800px; margin: 0 auto; padding: 2rem;">
            <h2 style="margin-bottom: 1.5rem;">Post an Academic Query</h2>
            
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
                        <option value="">-- General Query / All Faculty --</option>
                        <?php while($row = $faculty_result->fetch_assoc()): ?>
                            <option value="<?php echo $row['id']; ?>"><?php echo $row['full_name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" class="form-control" placeholder="e.g., Data Structures Assignment 2" required>
                </div>

                <div class="form-group">
                    <label>Query / Message</label>
                    <textarea name="message" class="form-control" rows="5" placeholder="Type your query here..." required></textarea>
                </div>

                <div style="text-align: right;">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Submit Query</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
