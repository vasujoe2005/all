<?php
require_once '../../config/db.php';
require_once 'layout/header.php';

if (!isset($_GET['exam_id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['exam_id'];
$stmt = $pdo->prepare("SELECT * FROM exams WHERE id = ?");
$stmt->execute([$id]);
$exam = $stmt->fetch();

if (!$exam) die("Exam not found.");
?>

<div class="container" style="max-width: 800px;">
    <div class="glass-panel">
        <h1 style="margin-bottom: 1rem;"><?php echo htmlspecialchars($exam['title']); ?> - Instructions</h1>
        <div style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 8px; margin-bottom: 2rem;">
            <p><strong>Duration:</strong> <?php echo $exam['duration_minutes']; ?> Minutes</p>
            <p><strong>Total Marks:</strong> <?php echo $exam['total_marks']; ?></p>
        </div>

        <h3 style="margin-bottom: 1rem;">Please read the instructions carefully</h3>
        <ul style="list-style-position: inside; margin-bottom: 2rem; line-height: 1.8; color: var(--text-muted);">
            <li>The clock will be set at the server. The countdown timer in the top right corner will display the remaining time.</li>
            <li>When the timer reaches zero, the examination will end by itself. You will not be required to end or submit your examination.</li>
            <li>The Question Palette displayed on the right side of screen will show the status of each question.</li>
            <li>You can navigate to any question by clicking on the question number in the Question Palette.</li>
            <li><strong>Green:</strong> Answered</li>
            <li><strong>Red:</strong> Not Answered</li>
            <li><strong>Purple:</strong> Marked for Review</li>
        </ul>

        <div style="margin-bottom: 2rem;">
            <label style="display: flex; align-items: center; cursor: pointer;">
                <input type="checkbox" id="agree" style="width: 20px; height: 20px; margin-right: 1rem;">
                <span>I have read and understood the instructions. I agree that in case of not adhering to the instructions, I shall be liable to be debarred from this Test and/or to disciplinary action.</span>
            </label>
        </div>

        <button id="startBtn" class="btn btn-primary" style="width: 100%; opacity: 0.5; pointer-events: none;" onclick="startExam()">Proceed to Exam</button>
    </div>
</div>

<script>
    const cb = document.getElementById('agree');
    const btn = document.getElementById('startBtn');
    
    cb.addEventListener('change', function() {
        if(this.checked) {
            btn.style.opacity = '1';
            btn.style.pointerEvents = 'all';
        } else {
            btn.style.opacity = '0.5';
            btn.style.pointerEvents = 'none';
        }
    });

    function startExam() {
        // Request Full Screen
        document.documentElement.requestFullscreen().catch((e) => {
            console.log(e);
        });
        window.location.href = "take_exam.php?exam_id=<?php echo $id; ?>";
    }
</script>
</body>
</html>
