<?php
require_once '../../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /2025/cbt/index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$exam_id = $_GET['exam_id']; // Should ideally be POST for security

// Mark attempt as completed
$stmt = $pdo->prepare("UPDATE exam_attempts SET status='completed', submission_time=NOW() WHERE user_id=? AND exam_id=?");
$stmt->execute([$user_id, $exam_id]);

// Calculate Score (Optional: triggers auto-evaluation)
// For now, simply calculate based on answers
$score = 0;
// Fetch questions
$qs = $pdo->prepare("SELECT id, correct_answer, marks, negative_marks FROM questions WHERE exam_id=?");
$qs->execute([$exam_id]);
$questions = $qs->fetchAll();

foreach($questions as $q) {
    // Get response
    $res = $pdo->prepare("SELECT selected_option, status FROM student_responses WHERE user_id=? AND exam_id=? AND question_id=?");
    $res->execute([$user_id, $exam_id, $q['id']]);
    $r = $res->fetch();
    
    if($r) {
        $selected = trim($r['selected_option']);
        $status = $r['status'];
        $correct = trim($q['correct_answer']);
        
        // Per JEE norms, 'Answered' AND 'Answered & Marked for Review' are BOTH evaluated.
        if(($status == 'answered' || $status == 'answered_marked_for_review') && $selected != '') {
             // Handle Multiple Correct (comma separated) sorting for comparison
             $selParts = explode(',', $selected);
             $corParts = explode(',', $correct);
             sort($selParts);
             sort($corParts);
             
             if($selParts == $corParts) {
                 $score += $q['marks'];
             } else {
                 $score -= $q['negative_marks'];
             }
        }
    }
}

// Update score
$upd = $pdo->prepare("UPDATE exam_attempts SET total_score=? WHERE user_id=? AND exam_id=?");
$upd->execute([$score, $user_id, $exam_id]);

?>
<?php $pageTitle = "Exam Submitted"; include 'layout/header.php'; ?>

<div class="container" style="text-align: center; padding-top: 5rem;">
    <div class="glass-panel" style="display: inline-block; padding: 4rem;">
        <div style="font-size: 4rem; margin-bottom: 1rem;">✅</div>
        <h1>Exam Submitted Successfully</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Your responses have been recorded.</p>
        <a href="dashboard.php" class="btn btn-primary">Return to Dashboard</a>
    </div>
</div>

</body>
</html>
