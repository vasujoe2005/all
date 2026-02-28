<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
requireAdmin();

$stats = $pdo->query("
    SELECT 
        m.id, m.team_a, m.team_b, m.match_date,
        COUNT(b.id) as total_bookings,
        SUM(b.total_amount) as revenue
    FROM matches m
    LEFT JOIN bookings b ON m.id = b.match_id
    GROUP BY m.id
    ORDER BY m.match_date DESC
")->fetchAll();

require_once '../includes/header.php';
?>

<h2>Booking Stats</h2>

<?php if (isset($_GET['match_id'])): 
    $match_id = $_GET['match_id'];
    $match_stmt = $pdo->prepare("SELECT m.*, s.name as stadium_name FROM matches m JOIN stadiums s ON m.stadium_id = s.id WHERE m.id = ?");
    $match_stmt->execute([$match_id]);
    $match_info = $match_stmt->fetch();

    $bookings_stmt = $pdo->prepare("
       SELECT b.id, u.name as user_name, u.email, b.total_amount, b.booking_time,
              GROUP_CONCAT(CONCAT(s.zone, ' - ', s.seat_number, ' (₹', s.price, ')') SEPARATOR ', ') as seats_list
       FROM bookings b
       JOIN users u ON b.user_id = u.id
       JOIN booked_seats bs ON b.id = bs.booking_id
       JOIN seats s ON bs.seat_id = s.id
       WHERE b.match_id = ?
       GROUP BY b.id
       ORDER BY b.booking_time DESC
    ");
    $bookings_stmt->execute([$match_id]);
    $match_bookings = $bookings_stmt->fetchAll();
?>
    <div class="card" style="margin-bottom: 2rem;">
        <h3>Bookings for <?php echo htmlspecialchars($match_info['team_a'] . ' vs ' . $match_info['team_b']); ?></h3>
        <p><strong>Date:</strong> <?php echo $match_info['match_date']; ?> | <strong>Stadium:</strong> <?php echo htmlspecialchars($match_info['stadium_name']); ?></p>
        <a href="booking_stats.php" class="btn btn-secondary btn-sm" style="margin-bottom: 10px;">&larr; Back to All Matches</a>
        
        <?php if (count($match_bookings) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>User</th>
                        <th>Seats</th>
                        <th>Amount</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($match_bookings as $bk): ?>
                    <tr>
                        <td>#<?php echo $bk['id']; ?></td>
                        <td>
                            <?php echo htmlspecialchars($bk['user_name']); ?><br>
                            <small class="text-muted"><?php echo htmlspecialchars($bk['email']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($bk['seats_list']); ?></td>
                        <td>₹<?php echo number_format($bk['total_amount'], 2); ?></td>
                        <td><?php echo $bk['booking_time']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align:center; padding: 20px;">No bookings found for this match yet.</p>
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="card">
    <h3>All Matches Overview</h3>
    <table>
        <thead>
            <tr>
                <th>Match</th>
                <th>Date</th>
                <th>Total Bookings</th>
                <th>Revenue</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($stats as $row): ?>
            <tr <?php echo (isset($_GET['match_id']) && $_GET['match_id'] == $row['id']) ? 'style="background-color: #f0f8ff;"' : ''; ?>>
                <td><?php echo htmlspecialchars($row['team_a'] . ' vs ' . $row['team_b']); ?></td>
                <td><?php echo $row['match_date']; ?></td>
                <td><?php echo $row['total_bookings']; ?></td>
                <td>₹<?php echo number_format($row['revenue'] ?? 0, 2); ?></td>
                <td><a href="?match_id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">View Details</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
