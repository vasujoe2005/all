<?php
require '../config/db.php';
require '../includes/functions.php';

if (!isAdmin()) {
    redirect('index.php');
}

// Stats
$total_voters = $pdo->query("SELECT COUNT(*) FROM voters")->fetchColumn();
$verified_voters = $pdo->query("SELECT COUNT(*) FROM voters WHERE is_verified = 1")->fetchColumn();
$votes_cast = $pdo->query("SELECT COUNT(*) FROM votes")->fetchColumn();

// Results
$stmt = $pdo->query("
    SELECT c.name, c.party, c.photo, COUNT(v.id) as vote_count 
    FROM candidates c 
    LEFT JOIN votes v ON c.id = v.candidate_id 
    GROUP BY c.id 
    ORDER BY vote_count DESC
");
$results = $stmt->fetchAll();

require '../includes/header.php';
?>

<div class="container" style="padding: 50px 0;">
    <h1 style="margin-bottom: 30px;">Election Control Center</h1>
    
    <!-- Stats Grid -->
    <div class="grid-3" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px;">
        <div class="glass-card" style="text-align: center;">
            <h3 style="color: var(--text-muted); font-size: 1rem;">Total Voters</h3>
            <p style="font-size: 2.5rem; font-weight: 700;"><?php echo $total_voters; ?></p>
        </div>
        <div class="glass-card" style="text-align: center;">
            <h3 style="color: var(--text-muted); font-size: 1rem;">Verified</h3>
            <p style="font-size: 2.5rem; font-weight: 700; color: var(--success);"><?php echo $verified_voters; ?></p>
        </div>
        <div class="glass-card" style="text-align: center;">
            <h3 style="color: var(--text-muted); font-size: 1rem;">Total Votes Cast</h3>
            <p style="font-size: 2.5rem; font-weight: 700; color: var(--accent-color);"><?php echo $votes_cast; ?></p>
        </div>
    </div>

    <!-- Active Elections Summary -->
    <h2 style="margin-bottom: 20px;">Active Elections</h2>
    <div class="grid-3" style="gap: 20px; margin-bottom: 40px;">
        <?php
        $active_elections = $pdo->query("SELECT * FROM elections WHERE start_time <= NOW() AND end_time >= NOW() ORDER BY end_time ASC")->fetchAll();
        if (count($active_elections) > 0):
            foreach ($active_elections as $ae):
                $time_left = strtotime($ae['end_time']) - time();
                $hours = floor($time_left / 3600);
        ?>
            <div class="glass-card" style="border-left: 4px solid var(--success);">
                <h3><?php echo htmlspecialchars($ae['title']); ?></h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 5px;">Ends in <?php echo $hours; ?> hours</p>
                <div style="margin-top: 15px;">
                    <a href="elections.php?edit=<?php echo $ae['id']; ?>" class="btn btn-outline" style="font-size: 0.8rem; padding: 5px 10px;">Manage</a>
                </div>
            </div>
        <?php endforeach; 
        else: ?>
            <div class="glass-card" style="grid-column: 1 / -1; color: var(--text-muted);">
                No currently active elections. <a href="elections.php" style="color: var(--primary-color);">Schedule one?</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Results Overview by Election -->
    <h2 style="margin-bottom: 20px;">Live Results</h2>
    
    <?php
    $all_elections = $pdo->query("SELECT * FROM elections ORDER BY created_at DESC")->fetchAll();
    foreach ($all_elections as $election):
        // Fetch results for this election
        $stmt = $pdo->prepare("
            SELECT c.name, c.party, c.photo, COUNT(v.id) as vote_count 
            FROM candidates c 
            LEFT JOIN votes v ON c.id = v.candidate_id 
            WHERE c.election_id = ?
            GROUP BY c.id 
            ORDER BY vote_count DESC
        ");
        $stmt->execute([$election['id']]);
        $results = $stmt->fetchAll();
        
        // Count total votes for this election
        $stmt_total = $pdo->prepare("SELECT COUNT(*) FROM votes WHERE election_id = ?");
        $stmt_total->execute([$election['id']]);
        $election_total_votes = $stmt_total->fetchColumn();
    ?>
    <div class="glass-card" style="margin-bottom: 30px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px;">
            <h3 style="margin: 0;"><?php echo htmlspecialchars($election['title']); ?></h3>
            <span style="font-size: 0.9rem; color: var(--text-muted);">Total Votes: <?php echo $election_total_votes; ?></span>
        </div>

        <?php if (count($results) > 0): ?>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; color: var(--text-muted);">
                    <th style="padding: 10px;">Candidate</th>
                    <th style="padding: 10px;">Party</th>
                    <th style="padding: 10px;">Votes</th>
                    <th style="padding: 10px;">%</th>
                    <th style="padding: 10px; width: 40%;">Visual</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): 
                    $percent = $election_total_votes > 0 ? round(($row['vote_count'] / $election_total_votes) * 100, 1) : 0;
                ?>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <td style="padding: 10px; display: flex; align-items: center; gap: 10px;">
                        <img src="<?php echo $row['photo']; ?>" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;">
                        <?php echo htmlspecialchars($row['name']); ?>
                    </td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($row['party']); ?></td>
                    <td style="padding: 10px; font-weight: bold;"><?php echo $row['vote_count']; ?></td>
                    <td style="padding: 10px;"><?php echo $percent; ?>%</td>
                    <td style="padding: 10px;">
                        <div style="background: rgba(255,255,255,0.1); height: 6px; border-radius: 3px; overflow: hidden;">
                            <div style="background: var(--success); height: 100%; width: <?php echo $percent; ?>%;"></div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p style="color: var(--text-muted); font-style: italic;">No candidates available yet.</p>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>

<?php require '../includes/footer.php'; ?>
