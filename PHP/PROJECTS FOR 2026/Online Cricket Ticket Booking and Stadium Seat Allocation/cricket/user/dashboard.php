<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
requireLogin();

// User bookings
$my_bookings = $pdo->prepare("
    SELECT b.*, m.team_a, m.team_b, m.match_date, s.name as stadium_name
    FROM bookings b
    JOIN matches m ON b.match_id = m.id
    JOIN stadiums s ON m.stadium_id = s.id
    WHERE b.user_id = ?
    ORDER BY m.match_date DESC, b.booking_time DESC
");
$my_bookings->execute([$_SESSION['user_id']]);
$bookings = $my_bookings->fetchAll();

require_once '../includes/header.php';
?>

<h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</h2>
<?php echo flash('success'); ?>

<h3 style="margin-top: 30px; margin-bottom: 20px;">Upcoming Matches</h3>
    
    <?php
    // Fetch upcoming matches
    $upcoming = $pdo->query("
        SELECT m.*, s.name as stadium_name, s.location 
        FROM matches m 
        JOIN stadiums s ON m.stadium_id = s.id 
        WHERE m.match_date >= CURDATE() 
        ORDER BY m.match_date ASC 
        LIMIT 3
    ")->fetchAll();
    ?>

    <?php if (count($upcoming) > 0): ?>
        <div style="display: flex; flex-direction: column; gap: 15px;">
            <?php foreach ($upcoming as $m): ?>
                <div class="card match-card" style="margin-bottom: 0;">
                    <div>
                        <div class="teams" style="font-size: 1.1rem;"><?php echo htmlspecialchars($m['team_a']); ?> <span style="color: #888; font-size: 0.8em;">vs</span> <?php echo htmlspecialchars($m['team_b']); ?></div>
                        <div class="match-info" style="font-size: 0.9em;">
                            📅 <?php echo date('d M Y', strtotime($m['match_date'])); ?> | ⏰ <?php echo date('h:i A', strtotime($m['match_time'])); ?> | 📍 <?php echo htmlspecialchars($m['stadium_name']); ?>
                        </div>
                    </div>
                    <div>
                        <a href="seat_selection.php?match_id=<?php echo $m['id']; ?>" class="btn btn-primary" style="padding: 8px 16px; font-size: 0.9rem;">Book Now</a>
                    </div>
                </div>
            <?php endforeach; ?>
            <div style="text-align: center; margin-top: 10px;">
                <a href="matches.php" class="btn btn-secondary" style="font-size: 0.9rem;">View All Matches</a>
            </div>
        </div>
    <?php else: ?>
        <div class="card">
            <p>No upcoming matches found.</p>
        </div>
    <?php endif; ?>

<h3 style="margin-top: 30px;">Your Bookings</h3>

<?php if (count($bookings) > 0): ?>
    <div style="display: flex; flex-direction: column; gap: 15px;">
        <?php foreach ($bookings as $b): ?>
            <div class="card match-card" style="margin-bottom: 0;">
                <div>
                    <div class="teams"><?php echo htmlspecialchars($b['team_a'] . ' vs ' . $b['team_b']); ?></div>
                    <div class="match-info">
                        📅 <?php echo $b['match_date']; ?> | 🏟️ <?php echo htmlspecialchars($b['stadium_name']); ?>
                    </div>
                    <div style="margin-top: 5px; color: var(--success); font-weight: bold;">
                        Booking ID: #<?php echo $b['id']; ?> | Paid: ₹<?php echo number_format($b['total_amount'], 2); ?>
                    </div>
                </div>
                <div>
                    <a href="ticket.php?id=<?php echo $b['id']; ?>" class="btn btn-secondary">View Ticket</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="card">
        <p>You haven't booked any tickets yet.</p>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
