<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
requireLogin();

$matches = $pdo->query("
    SELECT m.*, s.name as stadium_name, s.location 
    FROM matches m 
    JOIN stadiums s ON m.stadium_id = s.id 
    WHERE m.match_date >= CURDATE() 
    ORDER BY m.match_date ASC
")->fetchAll();

require_once '../includes/header.php';
?>

<h2>Upcoming Matches</h2>

<div class="matches-list">
    <?php foreach ($matches as $m): ?>
        <div class="match-card">
            <div>
                <div class="teams"><?php echo htmlspecialchars($m['team_a']); ?> <span style="color: #888;">vs</span> <?php echo htmlspecialchars($m['team_b']); ?></div>
                <div class="match-info">
                    📅 <?php echo date('D, d M Y', strtotime($m['match_date'])); ?> 
                    ⏰ <?php echo date('h:i A', strtotime($m['match_time'])); ?>
                    <br>
                    📍 <?php echo htmlspecialchars($m['stadium_name']) . ', ' . htmlspecialchars($m['location']); ?>
                </div>
            </div>
            <div>
                <a href="seat_selection.php?match_id=<?php echo $m['id']; ?>" class="btn btn-primary">Book Seats</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
