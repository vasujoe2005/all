<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $team_a = $_POST['team_a'];
    $team_b = $_POST['team_b'];
    $match_date = $_POST['match_date'];
    $match_time = $_POST['match_time'];
    $stadium_id = $_POST['stadium_id'];

    if ($team_a && $team_b && $match_date && $stadium_id) {
        $today = date('Y-m-d');
        if ($match_date < $today) {
            flash('error', 'Cannot schedule a match in the past!');
        } else {
            $stmt = $pdo->prepare("INSERT INTO matches (team_a, team_b, match_date, match_time, stadium_id) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$team_a, $team_b, $match_date, $match_time, $stadium_id])) {
                flash('success', 'Match added successfully!');
                header("Location: dashboard.php");
                exit();
            } else {
                flash('error', 'Failed to add match', 'error');
            }
        }
    }
}

$stadiums = $pdo->query("SELECT * FROM stadiums")->fetchAll();

require_once '../includes/header.php';
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h2>Add New Match</h2>
    <?php echo flash('error'); ?>
    <form method="POST">
        <div class="form-group">
            <label>Team A</label>
            <input type="text" name="team_a" class="form-control" required placeholder="e.g. India">
        </div>
        <div class="form-group">
            <label>Team B</label>
            <input type="text" name="team_b" class="form-control" required placeholder="e.g. Australia">
        </div>
        <div class="form-group">
            <div style="display: flex; gap: 10px;">
                <div style="flex: 1;">
                    <label>Date</label>
                    <input type="date" name="match_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div style="flex: 1;">
                    <label>Time</label>
                    <input type="time" name="match_time" class="form-control" required>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label>Stadium</label>
            <select name="stadium_id" class="form-control" required>
                <option value="">Select Stadium</option>
                <?php foreach ($stadiums as $s): ?>
                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name']); ?> (<?php echo $s['location']; ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Schedule Match</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
