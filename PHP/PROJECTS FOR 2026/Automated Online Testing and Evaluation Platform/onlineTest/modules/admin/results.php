<?php
require_once '../../config/db.php';
require_once 'layout/header.php';

$exam_id = isset($_GET['exam_id']) ? $_GET['exam_id'] : null;
?>

<div class="container" style="max-width: 100%; padding: 0;">
    <h1>Exam Results</h1>
    
    <div class="glass-panel" style="margin-bottom: 2rem;">
        <form method="GET" action="">
            <div style="display: flex; gap: 1rem; align-items: flex-end;">
                <div class="form-group" style="margin-bottom: 0; flex-grow: 1;">
                    <label class="form-label">Select Exam</label>
                    <select name="exam_id" class="form-control" onchange="this.form.submit()">
                        <option value="">-- Choose Exam --</option>
                        <?php
                        $exams = $pdo->query("SELECT id, title FROM exams ORDER BY created_at DESC");
                        while($ex = $exams->fetch()) {
                            $sel = ($ex['id'] == $exam_id) ? 'selected' : '';
                            echo "<option value='{$ex['id']}' $sel>{$ex['title']}</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
        </form>
    </div>

    <?php if($exam_id): ?>
    <div class="glass-panel">
        <h3>Rank List</h3>
        <table style="width: 100%; text-align: left; border-collapse: collapse; margin-top: 1rem;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="padding: 1rem;">Rank</th>
                    <th style="padding: 1rem;">Student Name</th>
                    <th style="padding: 1rem;">Email</th>
                    <th style="padding: 1rem;">Score</th>
                    <th style="padding: 1rem;">Status</th>
                    <th style="padding: 1rem;">Submitted At</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch results ordered by score
                $stmt = $pdo->prepare("
                    SELECT a.*, u.name, u.email 
                    FROM exam_attempts a 
                    JOIN users u ON a.user_id = u.id 
                    WHERE a.exam_id = ? 
                    ORDER BY a.total_score DESC
                ");
                $stmt->execute([$exam_id]);
                $rank = 1;
                while($row = $stmt->fetch()):
                ?>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <td style="padding: 1rem;">#<?php echo $rank++; ?></td>
                    <td style="padding: 1rem; font-weight: 500;"><?php echo htmlspecialchars($row['name']); ?></td>
                    <td style="padding: 1rem; color: var(--text-muted);"><?php echo htmlspecialchars($row['email']); ?></td>
                    <td style="padding: 1rem; font-weight: 700; color: var(--primary);"><?php echo $row['total_score'] !== null ? $row['total_score'] : 'N/A'; ?></td>
                    <td style="padding: 1rem;"><?php echo ucfirst($row['status']); ?></td>
                    <td style="padding: 1rem; font-size: 0.9rem; color: var(--text-muted);"><?php echo $row['submission_time']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <?php if($stmt->rowCount() == 0): ?>
            <div style="padding: 2rem; text-align: center; color: var(--text-muted);">No attempts found for this exam.</div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
