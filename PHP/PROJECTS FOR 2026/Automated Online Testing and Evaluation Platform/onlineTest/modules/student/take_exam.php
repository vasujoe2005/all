<?php
require_once '../../config/db.php';

// Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student') {
    header("Location: /2025/cbt/index.php");
    exit;
}

$exam_id = $_GET['exam_id'];
$user_id = $_SESSION['user_id'];

// Fetch Exam Details
$stmt = $pdo->prepare("SELECT * FROM exams WHERE id = ?");
$stmt->execute([$exam_id]);
$exam = $stmt->fetch();

if (!$exam) die("Exam not found");

// Check/Create Attempt
$stmt = $pdo->prepare("SELECT * FROM exam_attempts WHERE user_id = ? AND exam_id = ?");
$stmt->execute([$user_id, $exam_id]);
$attempt = $stmt->fetch();

if (!$attempt) {
    if (time() > strtotime($exam['end_time'])) die("Exam has ended.");
    $ins = $pdo->prepare("INSERT INTO exam_attempts (user_id, exam_id, start_time, status) VALUES (?, ?, NOW(), 'ongoing')");
    $ins->execute([$user_id, $exam_id]);
    $attempt = ['start_time' => date('Y-m-d H:i:s'), 'status' => 'ongoing'];
} elseif ($attempt['status'] == 'completed') {
    header("Location: dashboard.php");
    exit;
}

// Fetch Questions
// Note: In a real system, we'd have sections. Here we mock them or treat all as 'General'
$qStmt = $pdo->prepare("SELECT * FROM questions WHERE exam_id = ? ORDER BY id ASC");
$qStmt->execute([$exam_id]);
$questions = $qStmt->fetchAll();

// Fetch Responses
$rStmt = $pdo->prepare("SELECT question_id, selected_option, status FROM student_responses WHERE user_id = ? AND exam_id = ?");
$rStmt->execute([$user_id, $exam_id]);
$responses = $rStmt->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_UNIQUE);

// Calculate Time
$now = time();
$endTime = strtotime($exam['end_time']);
$attemptStart = strtotime($attempt['start_time']);
$durationSec = $exam['duration_minutes'] * 60;
$maxEnd = $attemptStart + $durationSec;
$finalEnd = min($endTime, $maxEnd);
$timeLeft = $finalEnd - $now;

if ($timeLeft <= 0) {
    header("Location: submit_exam.php?exam_id=" . $exam_id);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CBT Exam | <?php echo htmlspecialchars($exam['title']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Using specific Exam CSS -->
    <link rel="stylesheet" href="/2025/cbt/assets/css/exam_style.css">
</head>
<body oncontextmenu="return false;">

<div class="exam-layout">
    <!-- Header -->
    <div class="exam-header">
        <div>
            <h2 style="margin:0; font-size: 1.2rem;">Automated Online Testing and Evaluation Platform</h2>
        </div>
        <div class="header-info">
            Exam: <?php echo htmlspecialchars($exam['title']); ?> | 
            Candidate: <?php echo htmlspecialchars($_SESSION['user_name']); ?>
        </div>
        <div>
            Time Left: <span id="timer" class="timer-box">00:00:00</span>
        </div>
    </div>

    <div class="exam-body">
        <!-- Question Area -->
        <main class="col-question">
            <!-- Simulated Sections (If we had them, we'd loop. For now hardcode 'General') -->
            <div class="section-tabs">
                <div class="sec-tab active">General Section</div>
            </div>

            <div class="question-header">
                <span id="qNum">Question No. 1</span>
                <div>
                    Marks: <span id="qMarks" style="color:var(--success-green)">+4</span> / <span id="qNeg" style="color:var(--danger-red)">-1</span>
                </div>
            </div>

            <div class="question-content" id="qContent">
                <!-- Question Text Injected Here -->
            </div>

            <div class="exam-footer">
                <div>
                    <button class="btn btn-outline" onclick="loadQuestion(currentIdx - 1)" id="prevBtn">Previous</button>
                    <button class="btn btn-primary" onclick="loadQuestion(currentIdx + 1)" id="nextBtn">Next</button>
                </div>
                <div>
                    <button class="btn btn-warning" onclick="markReviewNext()" style="background:#purple; border-color:purple; color: #333;">Mark for Review & Next</button>
                    <button class="btn btn-outline" onclick="clearResponse()">Clear Response</button>
                    <button class="btn btn-success" onclick="saveNext()">Save & Next</button>
                </div>
                <div>
                    <button class="btn btn-danger" onclick="submitExam()">Submit Test</button>
                </div>
            </div>
        </main>

        <!-- Sidebar -->
        <aside class="col-sidebar">
            <div class="candidate-info">
                <div class="candidate-img">User</div>
                <div style="font-size: 0.9rem;">
                    <strong><?php echo $_SESSION['user_name']; ?></strong><br>
                    <span style="color:#666">Roll No: <?php echo $user_id; ?></span>
                </div>
            </div>

            <div class="palette-legend">
                <div class="legend-item"><span class="q-btn not_answered" style="width:20px;height:20px; font-size:0;"></span> Not Answered</div>
                <div class="legend-item"><span class="q-btn answered" style="width:20px;height:20px; font-size:0;"></span> Answered</div>
                <div class="legend-item"><span class="q-btn not_visited" style="width:20px;height:20px; font-size:0;"></span> Not Visited</div>
                <div class="legend-item"><span class="q-btn marked_for_review" style="width:20px;height:20px; font-size:0;"></span> Review</div>
                <div class="legend-item"><span class="q-btn answered_marked_for_review" style="width:20px;height:20px; font-size:0;"></span> Ans & Review</div>
            </div>

            <div style="background: #dceef9; padding: 0.5rem; text-align:center; font-weight:bold; color: #31708f; border-bottom:1px solid #bce8f1;">
                Question Palette
            </div>

            <div class="palette-cont">
                <div class="palette-grid" id="palette">
                    <!-- Buttons Injected Here -->
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
    // --- Data ---
    const questions = <?php echo json_encode($questions); ?>;
    const initialResponses = <?php echo json_encode($responses); ?>; // Keyed by ID
    const examId = <?php echo $exam_id; ?>;
    let seconds = <?php echo $timeLeft; ?>;

    // --- State ---
    let currentIdx = 0;
    // Map of qId -> { option: string|null, status: string }
    let responses = {};

    // --- Init ---
    questions.forEach(q => {
        if (initialResponses[q.id]) {
            responses[q.id] = {
                option: initialResponses[q.id].selected_option,
                status: initialResponses[q.id].status
            };
        } else {
            responses[q.id] = { option: null, status: 'not_visited' };
        }
    });

    // --- Timer ---
    const timerEl = document.getElementById('timer');
    const timerInt = setInterval(() => {
        seconds--;
        if (seconds <= 0) {
            clearInterval(timerInt);
            forceSubmit();
        } else {
            // Colors
            if(seconds < 300) { timerEl.classList.add('danger'); timerEl.classList.remove('warning'); }
            else if(seconds < 900) { timerEl.classList.add('warning'); }
            
            const h = Math.floor(seconds / 3600);
            const m = Math.floor((seconds % 3600) / 60);
            const s = seconds % 60;
            timerEl.innerText = `${h.toString().padStart(2,'0')}:${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
        }
    }, 1000);

    // --- Core Functions ---
    function renderPalette() {
        const p = document.getElementById('palette');
        p.innerHTML = '';
        questions.forEach((q, idx) => {
            const st = responses[q.id].status;
            const btn = document.createElement('div');
            btn.className = `q-btn ${st}`;
            btn.innerText = idx + 1;
            btn.onclick = () => loadQuestion(idx);
            p.appendChild(btn);
        });
    }

    function loadQuestion(idx) {
        if (idx < 0 || idx >= questions.length) return;
        currentIdx = idx;
        
        const q = questions[idx];
        const r = responses[q.id];

        // If 'not_visited', mark as 'not_answered' (Red) immediately upon visiting, per JEE rules usually.
        // Or keep 'not_answered' only when leaving without answer?
        // JEE logic: Visit -> Red (Not Answered) if unvisited.
        if (r.status === 'not_visited') {
            r.status = 'not_answered';
            sync(q.id, null, 'not_answered'); // Sync immediately
        }
        
        // Update Header
        document.getElementById('qNum').innerText = `Question No. ${idx + 1}`;
        document.getElementById('qMarks').innerText = `+${q.marks}`;
        document.getElementById('qNeg').innerText = `-${q.negative_marks}`;
        
        // Render Content
        let html = `<div style="margin-bottom: 2rem;"><strong>${q.question_text}</strong></div>`;
        html += renderOptions(q, r.option);
        document.getElementById('qContent').innerHTML = html;
        
        // Buttons
        document.getElementById('prevBtn').disabled = (idx === 0);
        document.getElementById('nextBtn').disabled = (idx === questions.length - 1);
        
        renderPalette();
    }

    function renderOptions(q, selectedVal) {
        // Handle comma-separated for multiple
        let selArr = selectedVal ? selectedVal.split(',') : [];
        if (q.question_type === 'mcq_single' || q.question_type === 'mcq_multiple') {
            const type = (q.question_type === 'mcq_single') ? 'radio' : 'checkbox';
            const opts = [
                {k:'a', v:q.option_a}, {k:'b', v:q.option_b}, 
                {k:'c', v:q.option_c}, {k:'d', v:q.option_d}
            ];
            
            return opts.map(o => {
                if(!o.v) return '';
                const checked = (q.question_type === 'mcq_single') 
                    ? (selectedVal === o.k ? 'checked' : '')
                    : (selArr.includes(o.k) ? 'checked' : '');
                    
                return `<label class="option-label">
                    <input type="${type}" name="ans_${q.id}" value="${o.k}" class="option-input" ${checked}>
                    <span>${o.v}</span>
                </label>`;
            }).join('');
        } else if (q.question_type === 'numeric') {
            return `<input type="number" id="num_${q.id}" value="${selectedVal||''}" class="form-control" placeholder="Enter Answer" style="width:200px">`;
        }
        return '';
    }

    // --- Actions ---
    function getSelectedValue(q) {
        if (q.question_type === 'mcq_single') {
            const el = document.querySelector(`input[name="ans_${q.id}"]:checked`);
            return el ? el.value : null;
        } else if (q.question_type === 'mcq_multiple') {
            const els = document.querySelectorAll(`input[name="ans_${q.id}"]:checked`);
            return Array.from(els).map(e => e.value).join(',');
        } else {
            const el = document.getElementById(`num_${q.id}`);
            return el ? el.value : null;
        }
    }

    function saveNext() {
        const q = questions[currentIdx];
        const val = getSelectedValue(q);
        
        if (val) {
            responses[q.id] = { option: val, status: 'answered' };
            sync(q.id, val, 'answered');
        } else {
            // Save Next without answer -> Not Answered
            responses[q.id] = { option: null, status: 'not_answered' };
            sync(q.id, null, 'not_answered');
        }
        
        if(currentIdx < questions.length - 1) loadQuestion(currentIdx + 1);
        else renderPalette();
    }

    function markReviewNext() {
        const q = questions[currentIdx];
        const val = getSelectedValue(q);
        
        let st = 'marked_for_review';
        if (val) st = 'answered_marked_for_review';
        
        responses[q.id] = { option: val, status: st };
        sync(q.id, val, st);
        
        if(currentIdx < questions.length - 1) loadQuestion(currentIdx + 1);
        else renderPalette();
    }

    function clearResponse() {
        const q = questions[currentIdx];
        // Clear UI
        const inputs = document.querySelectorAll(`input[name="ans_${q.id}"]`);
        inputs.forEach(i => i.checked = false);
        const num = document.getElementById(`num_${q.id}`);
        if(num) num.value = '';
        
        responses[q.id] = { option: null, status: 'not_answered' };
        sync(q.id, null, 'not_answered');
        renderPalette();
    }

    function sync(qid, val, st) {
        fetch('/2025/cbt/api/save_answer.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                exam_id: examId,
                question_id: qid,
                option: val,
                status: st
            })
        }); // Fire and forget
    }

    function submitExam() {
        // Summary
        let ans = 0, notAns = 0, rev = 0, notVis = 0;
        Object.values(responses).forEach(r => {
            if(r.status === 'answered' || r.status === 'answered_marked_for_review') ans++;
            else if(r.status === 'marked_for_review') rev++;
            else if(r.status === 'not_visited') notVis++;
            else notAns++;
        });

        const msg = `Exam Summary:\n
        Answered: ${ans}
        Not Answered: ${notAns}
        Marked for Review: ${rev}
        Not Visited: ${notVis}\n
        Are you sure you want to submit?`;

        if(confirm(msg)) {
            forceSubmit();
        }
    }

    function forceSubmit() {
        window.location.href = `submit_exam.php?exam_id=${examId}`;
    }

    // --- Security & Events ---
    document.addEventListener('keydown', (e) => {
        // Disable F5, Ctrl+R, etc. (Basic prevention)
        if(e.key === 'F5' || (e.ctrlKey && e.key === 'r')) e.preventDefault();
        // Disable Alt+Tab warning (Hard to block, but can detect blur)
    });
    
    // Full Screen Enforcement
    document.body.addEventListener('click', () => {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch(e=>{});
        }
    });

    window.addEventListener('blur', () => {
        console.log("User left window");
        // Could implement auto-submit here
    });
    
    // Start
    renderPalette();
    loadQuestion(0);

</script>
</body>
</html>
