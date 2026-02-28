<?php
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php';
requireRole('faculty');

$session_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($session_id == 0) header("Location: manage_sessions.php");

// Fetch Session Details
$session = $conn->query("SELECT * FROM feedback_sessions WHERE id = $session_id")->fetch_assoc();
if (!$session) die("Session not found");

// Fetch counts
$total_responses = $conn->query("SELECT COUNT(*) as c FROM session_responses WHERE session_id = $session_id")->fetch_assoc()['c'];

// Fetch Questions and Answers
$questions = $conn->query("SELECT * FROM session_questions WHERE session_id = $session_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Session Results</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include '../includes/faculty_nav.php'; ?>

    <div class="container">
        <div style="margin-bottom: 2rem;">
            <a href="manage_sessions.php" class="btn btn-secondary">&larr; Back</a>
        </div>

        <div class="glass-panel" style="padding: 2rem; margin-bottom: 2rem;">
            <h2>Results: <?php echo htmlspecialchars($session['title']); ?></h2>
            <p>Total Responses: <strong><?php echo $total_responses; ?></strong></p>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Period: <?php echo date('M d', strtotime($session['start_date'])); ?> - <?php echo date('M d', strtotime($session['end_date'])); ?></p>
        </div>

        <?php while($q = $questions->fetch_assoc()): ?>
            <div class="glass-panel" style="padding: 1.5rem; margin-bottom: 1.5rem;">
                <h4 style="margin-bottom: 1rem; color: var(--primary);"><?php echo htmlspecialchars($q['question_text']); ?></h4>
                
                <?php if($q['question_type'] == 'rating'): 
                    // Calculate breakdown
                    // Need to fetch stats for this specific question
                    $qid = $q['id'];
                    $stats_sql = "SELECT rating_value, COUNT(*) as count FROM question_answers WHERE question_id = $qid GROUP BY rating_value ORDER BY rating_value DESC";
                    $stats = $conn->query($stats_sql);
                    $data = [0,0,0,0,0]; // 1 to 5
                    $total = 0;
                    $sum = 0;
                    while($row = $stats->fetch_assoc()) {
                        if($row['rating_value'] >= 1 && $row['rating_value'] <= 5) {
                            $data[$row['rating_value']-1] = $row['count'];
                            $total += $row['count'];
                            $sum += ($row['rating_value'] * $row['count']);
                        }
                    }
                    $avg = $total > 0 ? round($sum / $total, 1) : 0;
                ?>
                    <div style="display: flex; align-items: center; gap: 2rem;">
                        <div style="flex: 1;">
                            <div style="font-size: 3rem; font-weight: bold; color: var(--accent);"><?php echo $avg; ?> <span style="font-size: 1.5rem;">/ 5</span></div>
                            <p style="color: var(--text-muted);">Average Rating</p>
                        </div>
                        <div style="flex: 2;">
                           <!-- Simple bars -->
                           <?php for($i=5; $i>=1; $i--): 
                               $count = $data[$i-1];
                               $percent = $total > 0 ? ($count / $total) * 100 : 0;
                           ?>
                                <div style="display: flex; align-items: center; margin-bottom: 0.25rem;">
                                    <span style="width: 20px; font-weight: bold;"><?php echo $i; ?></span>
                                    <div style="flex: 1; background: rgba(255,255,255,0.1); height: 8px; border-radius: 4px; margin: 0 10px;">
                                        <div style="width: <?php echo $percent; ?>%; background: var(--primary); height: 100%; border-radius: 4px;"></div>
                                    </div>
                                    <span style="width: 30px; text-align: right; color: var(--text-muted); font-size: 0.8rem;"><?php echo $count; ?></span>
                                </div>
                           <?php endfor; ?>
                        </div>
                    </div>

                <?php else: 
                    // Text responses
                    $qid = $q['id'];
                    $text_resp = $conn->query("SELECT answer_text FROM question_answers WHERE question_id = $qid AND answer_text IS NOT NULL ORDER BY id DESC LIMIT 10");
                ?>
                    <div style="background: rgba(0,0,0,0.2); border-radius: 0.5rem; padding: 1rem; max-height: 200px; overflow-y: auto;">
                        <?php if($text_resp->num_rows > 0): ?>
                            <ul style="list-style: none; padding: 0;">
                                <?php while($ans = $text_resp->fetch_assoc()): ?>
                                    <li style="padding: 0.5rem 0; border-bottom: 1px solid rgba(255,255,255,0.05); color: #e2e8f0;">
                                        "<?php echo htmlspecialchars($ans['answer_text']); ?>"
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                        <?php else: ?>
                            <p style="color: var(--text-muted); font-style: italic;">No text responses yet.</p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
