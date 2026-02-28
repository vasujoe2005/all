<?php
require_once '../../config/db.php';
require_once 'layout/header.php';

if (!isset($_GET['exam_id'])) {
    echo "No exam specified.";
    exit;
}

$exam_id = $_GET['exam_id'];
$exam = $pdo->prepare("SELECT * FROM exams WHERE id = ?");
$exam->execute([$exam_id]);
$exam = $exam->fetch();

if (!$exam) {
    echo "Exam not found.";
    exit;
}

$message = '';

// Add Question
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_question'])) {
    $q_text = $_POST['question_text'];
    $q_type = $_POST['question_type'];
    $opt_a = $_POST['option_a'];
    $opt_b = $_POST['option_b'];
    $opt_c = $_POST['option_c'];
    $opt_d = $_POST['option_d'];
    $correct = $_POST['correct_answer'];
    $marks = $_POST['marks'];
    $neg_marks = $_POST['negative_marks'];

    $stmt = $pdo->prepare("INSERT INTO questions (exam_id, question_text, question_type, option_a, option_b, option_c, option_d, correct_answer, marks, negative_marks) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$exam_id, $q_text, $q_type, $opt_a, $opt_b, $opt_c, $opt_d, $correct, $marks, $neg_marks])) {
        // Recalculate Total Marks
        $sumStmt = $pdo->prepare("SELECT SUM(marks) FROM questions WHERE exam_id = ?");
        $sumStmt->execute([$exam_id]);
        $newTotal = $sumStmt->fetchColumn();
        
        $updExam = $pdo->prepare("UPDATE exams SET total_marks = ? WHERE id = ?");
        $updExam->execute([$newTotal, $exam_id]);
        
        $message = "Question added. Exam Total Marks updated to $newTotal.";
    }
}
?>

<div class="container" style="max-width: 100%; padding: 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Add Questions: <?php echo htmlspecialchars($exam['title']); ?></h1>
        <a href="exams.php" class="btn-outline">Back to Exams</a>
    </div>

    <?php if($message): ?>
         <div style="background: rgba(81, 207, 102, 0.2); color: #51cf66; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="glass-panel" style="margin-bottom: 2rem;">
        <h3 style="margin-bottom: 1.5rem;">New Question</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Question Text (HTML allowed)</label>
                <textarea name="question_text" class="form-control" rows="3" required></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label class="form-label">Type</label>
                    <select name="question_type" class="form-control" id="qType">
                        <option value="mcq_single">MCQ (Single Correct)</option>
                        <option value="numeric">Numerical Value</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Marks (+)</label>
                    <input type="number" step="0.5" name="marks" class="form-control" value="4">
                </div>
                <div class="form-group">
                    <label class="form-label">Negative (-)</label>
                    <input type="number" step="0.5" name="negative_marks" class="form-control" value="1">
                </div>
            </div>

            <div id="mcqOptions">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Option A</label>
                        <input type="text" name="option_a" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Option B</label>
                        <input type="text" name="option_b" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Option C</label>
                        <input type="text" name="option_c" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Option D</label>
                        <input type="text" name="option_d" class="form-control">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Correct Answer</label>
                <input type="text" name="correct_answer" class="form-control" placeholder="For MCQ: 'a' or 'b'. For Numeric: '25'" required>
                <small style="color: var(--text-muted);">Enter option letter (a,b,c,d) for MCQ or exact number for Numeric.</small>
            </div>

            <button type="submit" name="add_question" class="btn btn-primary">Save Question</button>
        </form>
    </div>

    <!-- List Recent Questions -->
    <div class="glass-panel">
        <h3>Questions in this Exam</h3>
        <table style="width: 100%; text-align: left; margin-top: 1rem;">
        <?php
        $qs = $pdo->prepare("SELECT * FROM questions WHERE exam_id = ? ORDER BY id DESC");
        $qs->execute([$exam_id]);
        while($q = $qs->fetch()):
        ?>
            <tr style="border-bottom: 1px solid var(--border);">
                <td style="padding: 1rem;">
                    <div><?php echo strip_tags($q['question_text']); ?></div>
                    <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 0.5rem;">
                        Type: <?php echo $q['question_type']; ?> | Correct: <?php echo $q['correct_answer']; ?>
                    </div>
                </td>
                <td style="text-align: right;">
                    <span style="background: rgba(255,255,255,0.1); padding: 0.25rem 0.5rem; border-radius: 4px;">+<?php echo $q['marks']; ?> / -<?php echo $q['negative_marks']; ?></span>
                </td>
            </tr>
        <?php endwhile; ?>
        </table>
    </div>
</div>

<script>
    document.getElementById('qType').addEventListener('change', function(e) {
        const options = document.getElementById('mcqOptions');
        if (e.target.value === 'numeric') {
            options.style.display = 'none';
        } else {
            options.style.display = 'block';
        }
    });
</script>
</body>
</html>
