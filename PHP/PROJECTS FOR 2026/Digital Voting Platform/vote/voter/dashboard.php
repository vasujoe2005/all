<?php
require '../config/db.php';
require '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../index.php');
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM voters WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch All Elections
$stmt = $pdo->query("SELECT * FROM elections ORDER BY created_at DESC");
$elections = $stmt->fetchAll();

require '../includes/header.php';
?>

<div class="container" style="padding: 50px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="color: white; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">Voter Dashboard</h1>
        <div class="glass-card" style="padding: 10px 20px;">
            <span style="color: var(--text-muted); font-size: 0.9rem;">Voter ID:</span>
            <strong><?php echo htmlspecialchars($user['gov_id']); ?></strong>
        </div>
    </div>

    <div class="grid-2">
        <?php foreach ($elections as $election): 
            $now = time();
            $start = strtotime($election['start_time']);
            $end = strtotime($election['end_time']);
            
            // Check if voted in THIS election
            $v_stmt = $pdo->prepare("SELECT count(*) FROM votes WHERE voter_id = ? AND election_id = ?");
            $v_stmt->execute([$user_id, $election['id']]);
            $has_voted = $v_stmt->fetchColumn() > 0;

            $status = 'active';
            if ($now < $start) $status = 'upcoming';
            if ($now > $end) $status = 'closed';
        ?>
            <div class="glass-card" style="transition: transform 0.2s;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                    <h2 style="font-size: 1.5rem;"><?php echo htmlspecialchars($election['title']); ?></h2>
                    <?php if ($has_voted): ?>
                        <span class="badge" style="background: var(--success); padding: 5px 10px; border-radius: 4px; font-size: 0.8rem;">VOTED</span>
                    <?php else: ?>
                        <span class="badge" style="background: <?php echo $status == 'active' ? 'var(--primary-color)' : 'var(--text-muted)'; ?>; padding: 5px 10px; border-radius: 4px; font-size: 0.8rem;">
                            <?php echo strtoupper($status); ?>
                        </span>
                    <?php endif; ?>
                </div>
                
                <p style="color: var(--text-muted); margin-bottom: 20px; min-height: 40px;">
                    <?php echo htmlspecialchars($election['description']); ?>
                </p>

                <div style="background: rgba(255,255,255,0.05); padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 0.9rem;">
                    <div>&#128197; <?php echo date('M d, g:i a', $start); ?> - <?php echo date('M d, g:i a', $end); ?></div>
                    
                    <?php if ($status == 'active' || $status == 'upcoming'): 
                        $target_time = $status == 'active' ? $end : $start;
                        $timer_id = 'timer_' . $election['id'];
                        $label = $status == 'active' ? 'Ends in:' : 'Starts in:';
                    ?>
                        <div style="margin-top: 10px; font-weight: bold; color: <?php echo $status == 'active' ? 'var(--accent-color)' : 'var(--text-muted)'; ?>;">
                            <?php echo $label; ?> <span id="<?php echo $timer_id; ?>">Loading...</span>
                        </div>
                        <script>
                            (function() {
                                const targetDate = new Date("<?php echo date('Y-m-d H:i:s', $target_time); ?>").getTime();
                                const timerElement = document.getElementById("<?php echo $timer_id; ?>");
                                
                                const updateTimer = () => {
                                    const now = new Date().getTime();
                                    const distance = targetDate - now;
                                    
                                    if (distance < 0) {
                                        timerElement.innerHTML = "Updating...";
                                        window.location.reload();
                                        return;
                                    }
                                    
                                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                                    
                                    timerElement.innerHTML = days + "d " + hours + "h " + minutes + "m " + seconds + "s ";
                                };
                                
                                setInterval(updateTimer, 1000);
                                updateTimer(); // Initial call
                            })();
                        </script>
                    <?php endif; ?>
                </div>

                <?php if ($has_voted): ?>
                    <button class="btn btn-outline" disabled style="width: 100%; opacity: 0.5; cursor: not-allowed;">Vote Submitted</button>
                    <p style="text-align: center; color: var(--success); font-size: 0.8rem; margin-top: 10px;">Thank you for participating.</p>
                <?php else: ?>
                    <?php if ($status == 'active'): ?>
                        <a href="verify_gov_id.php?election_id=<?php echo $election['id']; ?>" class="btn btn-primary" style="width: 100%; display: block;">Enter Voting Booth</a>
                    <?php elseif ($status == 'upcoming'): ?>
                        <button class="btn btn-outline" disabled style="width: 100%; opacity: 0.5;">Opens Soon</button>
                    <?php else: ?>
                        <button class="btn btn-outline" disabled style="width: 100%; opacity: 0.5;">Election Closed</button>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    
    <?php if (empty($elections)): ?>
        <div class="glass-card" style="text-align: center; color: var(--text-muted);">
            No elections scheduled at this time.
        </div>
    <?php endif; ?>
</div>

<?php require '../includes/footer.php'; ?>
