<?php
require_once '../../config/db.php';
require_once 'layout/header.php';

// Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student') {
    header("Location: /2025/cbt/index.php");
    exit;
}

$exam_id = $_GET['exam_id'];
$user_id = $_SESSION['user_id'];
$now = date('Y-m-d H:i:s');

// 1. Fetch Exam & Attempt
$stmt = $pdo->prepare("SELECT * FROM exams WHERE id = ?");
$stmt->execute([$exam_id]);
$exam = $stmt->fetch();

$check = $pdo->prepare("SELECT * FROM exam_attempts WHERE user_id = ? AND exam_id = ?");
$check->execute([$user_id, $exam_id]);
$attempt = $check->fetch();

if(!$exam || !$attempt) die("Invalid Access");

// 2. Security Check: Time > End Time?
if($now < $exam['end_time']) {
    die("<div class='container'><h1>Results are not yet released.</h1><p>Please wait until the exam time is over.</p></div>");
}

// 3. Fetch Questions & Responses
$qStmt = $pdo->prepare("SELECT * FROM questions WHERE exam_id = ?");
$qStmt->execute([$exam_id]);
$questions = $qStmt->fetchAll();

// Map responses by Question ID
$rStmt = $pdo->prepare("SELECT * FROM student_responses WHERE user_id = ? AND exam_id = ?");
$rStmt->execute([$user_id, $exam_id]);
$responses = $rStmt->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_UNIQUE);

// 4. Calculate Detailed Metrics
$score = 0;
$total_q = count($questions);
$correct_count = 0;
$wrong_count = 0;
$unanswered_count = 0;
?>

<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 2rem;">
        <h1>Result: <?php echo htmlspecialchars($exam['title']); ?></h1>
        <a href="dashboard.php" class="btn-outline">Back to Dashboard</a>
    </div>

    <!-- Score Card -->
    <div class="glass-panel" style="margin-bottom: 2rem; text-align:center;">
        <h2 style="font-size: 3rem; color: var(--primary);"><?php echo $attempt['total_score']; ?> / <?php echo $exam['total_marks']; ?></h2>
        <p style="color: var(--text-muted);">Total Score</p>
    </div>

    <div class="glass-panel">
        <h3>Detailed Analysis</h3>
        <table style="width: 100%; text-align: left; border-collapse: collapse; margin-top: 1rem;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="padding: 1rem;">Q.No</th>
                    <th style="padding: 1rem; width: 40%;">Question</th>
                    <th style="padding: 1rem;">Your Answer</th>
                    <th style="padding: 1rem;">Correct Answer</th>
                    <th style="padding: 1rem;">Status</th>
                    <th style="padding: 1rem;">Marks</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $i = 1;
                foreach($questions as $q):
                    $qid = $q['id'];
                    $user_res = isset($responses[$qid]) ? $responses[$qid] : null;
                    $my_ans = $user_res ? $user_res['selected_option'] : null;
                    $status = 'Unanswered';
                    $rowColor = '';
                    $marks_awarded = 0;

                    // Logic
                    if($my_ans) {
                        // Normalize for multiple
                        $myPart = explode(',', $my_ans);
                        $corPart = explode(',', $q['correct_answer']);
                        sort($myPart);
                        sort($corPart);

                        if($myPart == $corPart) {
                            $status = 'Correct';
                            $rowColor = 'rgba(81, 207, 102, 0.1)';
                            $marks_awarded = $q['marks'];
                            $correct_count++;
                        } else {
                            $status = 'Wrong';
                            $rowColor = 'rgba(255, 107, 107, 0.1)';
                            $marks_awarded = -$q['negative_marks'];
                            $wrong_count++;
                        }
                    } else {
                        $unanswered_count++;
                    }
                ?>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05); background: <?php echo $rowColor; ?>">
                    <td style="padding: 1rem;"><?php echo $i++; ?></td>
                    <td style="padding: 1rem;"><?php echo strip_tags($q['question_text']); ?></td>
                    <td style="padding: 1rem;">
                        <?php 
                        if($my_ans) echo htmlspecialchars($my_ans); 
                        else echo "<span style='color:var(--text-muted)'>-</span>";
                        ?>
                    </td>
                    <td style="padding: 1rem; font-weight: bold;"><?php echo htmlspecialchars($q['correct_answer']); ?></td>
                    <td style="padding: 1rem; font-weight: 600;">
                        <?php if($status=='Correct') echo "<span style='color:#51cf66'>Correct</span>"; 
                              elseif($status=='Wrong') echo "<span style='color:#ff6b6b'>Wrong</span>";
                              else echo "<span style='color:var(--text-muted)'>Unanswered</span>"; ?>
                    </td>
                    <td style="padding: 1rem;"><?php echo ($marks_awarded > 0 ? "+$marks_awarded" : $marks_awarded); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
