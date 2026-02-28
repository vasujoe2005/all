<?php
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php';
requireRole('student');

$user_id = $_SESSION['user_id'];
$session_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($session_id == 0) {
    header("Location: active_sessions.php");
    exit();
}

// Fetch Session Info
$session_query = $conn->query("SELECT * FROM feedback_sessions WHERE id = $session_id");
if($session_query->num_rows == 0) die("Session not found or closed.");
$session = $session_query->fetch_assoc();

// Check existence
$check = $conn->query("SELECT id FROM session_responses WHERE session_id = $session_id AND student_id = $user_id");
if($check->num_rows > 0) {
    header("Location: active_sessions.php?error=You have already submitted this feedback.");
    exit();
}

// Handle Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn->begin_transaction();
    try {
        // Create Response
        $conn->query("INSERT INTO session_responses (session_id, student_id) VALUES ($session_id, $user_id)");
        $response_id = $conn->insert_id;

        // Process Answers
        foreach ($_POST['answers'] as $q_id => $answer) {
            $q_id = (int)$q_id;
            // Check type
            if (is_numeric($answer)) { // likely rating
                 // It's ambiguous from POST whether it's text or rating just by value, but usually separate inputs.
                 // Actually for this simple implementation, if the question type was rating, the input name would still be answers[q_id]
                 // We can fetch types or just store everything. Let's try to be smart or just store as text/int.
                 // To be clean, we should know the type. But for now, let's insert.
                 // We need to differentiate columns answer_text and rating_value.
                 // Let's assume we pass type in hidden field or just check value.
                 // Robust way: fetch questions again or use prefix.
                 // Let's rely on logic: if numeric and small (1-5), it might be rating.
                 // Better: Let's just insert into answer_text for text and rating_value for rating.
                 // To do that, we need to know the question type.
            }
             // For simplicity, let's just query the question type for each or fetch all first.
             // Optimize:
        }
        
        // Re-iterating properly
        $questions = $conn->query("SELECT id, question_type FROM session_questions WHERE session_id = $session_id");
        while($q = $questions->fetch_assoc()) {
            $qid = $q['id'];
            if(isset($_POST['answers'][$qid])) {
                $val = $_POST['answers'][$qid];
                $stmt = $conn->prepare("INSERT INTO question_answers (response_id, question_id, answer_text, rating_value) VALUES (?, ?, ?, ?)");
                $text_val = ($q['question_type'] == 'text') ? $val : NULL;
                $int_val = ($q['question_type'] == 'rating') ? (int)$val : NULL;
                $stmt->bind_param("iisi", $response_id, $qid, $text_val, $int_val);
                $stmt->execute();
            }
        }

        $conn->commit();
        header("Location: active_sessions.php?success=Submitted");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        die("Error: " . $e->getMessage());
    }
}

$questions = $conn->query("SELECT * FROM session_questions WHERE session_id = $session_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($session['title']); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 800px;">
        <div class="glass-panel" style="padding: 2rem;">
            <h2><?php echo htmlspecialchars($session['title']); ?></h2>
            <p style="margin-bottom: 2rem; color: var(--text-muted);"><?php echo htmlspecialchars($session['description']); ?></p>

            <form method="POST">
                <?php while($q = $questions->fetch_assoc()): ?>
                    <div class="form-group" style="margin-bottom: 2rem;">
                        <label style="font-size: 1.1rem; color: var(--text-main); margin-bottom: 1rem;"><?php echo htmlspecialchars($q['question_text']); ?></label>
                        
                        <?php if($q['question_type'] == 'text'): ?>
                            <textarea name="answers[<?php echo $q['id']; ?>]" class="form-control" rows="3" required></textarea>
                        <?php else: ?>
                            <div style="display: flex; gap: 1rem; font-size: 1.2rem;">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <label style="cursor: pointer;">
                                        <input type="radio" name="answers[<?php echo $q['id']; ?>]" value="<?php echo $i; ?>" required> <?php echo $i; ?>
                                    </label>
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Submit Feedback</button>
            </form>
        </div>
    </div>
</body>
</html>
