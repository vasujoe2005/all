<?php
require 'config/db.php';
require 'includes/functions.php';
require 'includes/header.php';

// Fetch active elections
$stmt = $pdo->prepare("SELECT * FROM elections WHERE start_time <= NOW() AND end_time >= NOW() ORDER BY end_time ASC");
$stmt->execute();
$active_elections = $stmt->fetchAll();
?>

<div class="hero">
    <div class="container grid-2">
        <div class="hero-content">
            <h1>Your Voice,<br><span>Your Power.</span></h1>
            <p>Experience the future of democracy. Secure, transparent, and verified digital voting for the modern era.</p>
            
            <?php if (!isLoggedIn()): ?>
                <div style="margin-top: 30px;">
                    <a href="voter/register.php" class="btn btn-primary">Register to Vote</a>
                    <a href="voter/index.php" class="btn btn-outline">Login</a>
                </div>
            <?php else: ?>
                <a href="voter/dashboard.php" class="btn btn-primary">Go to Dashboard</a>
            <?php endif; ?>
        </div>
        
        <div class="glass-card" style="align-self: center;">
            <h2 style="margin-bottom: 20px; color: var(--accent-color); border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px;">
                Active Elections
            </h2>
            
            <?php if (count($active_elections) > 0): ?>
                <ul style="list-style: none; padding: 0;">
                    <?php foreach ($active_elections as $ae): 
                        $time_left = strtotime($ae['end_time']) - time();
                        $hours_left = floor($time_left / 3600);
                    ?>
                        <li style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <h3 style="font-size: 1.1rem; margin-bottom: 5px;"><?php echo htmlspecialchars($ae['title']); ?></h3>
                            <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 8px;">
                                <?php echo htmlspecialchars($ae['description']); ?>
                            </p>
                            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem;">
                                <span style="color: var(--success);">&#9679; Live Now</span>
                                <span style="color: var(--text-muted);">Ends in <?php echo $hours_left; ?>h</span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <?php if (!isLoggedIn()): ?>
                    <div style="margin-top: 20px; text-align: center;">
                        <a href="voter/index.php" style="color: var(--accent-color); font-size: 0.9rem;">Login to participate &rarr;</a>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 20px 0; color: var(--text-muted);">
                    <p style="font-size: 1.1rem; margin-bottom: 10px;">No active elections currently.</p>
                    <p style="font-size: 0.9rem;">Check back later or register to get notified.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
