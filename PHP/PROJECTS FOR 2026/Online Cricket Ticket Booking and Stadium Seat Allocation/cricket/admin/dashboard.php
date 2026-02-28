<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
requireAdmin();

// Fetch specific statistics
// Total Bookings
$total_bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();

// Total Revenue
$total_revenue = $pdo->query("SELECT SUM(total_amount) FROM bookings")->fetchColumn();

// Occupancy per Zone
$occupancy = $pdo->query("
    SELECT s.zone, COUNT(bs.seat_id) as booked_count
    FROM booked_seats bs
    JOIN seats s ON bs.seat_id = s.id
    GROUP BY s.zone
")->fetchAll(PDO::FETCH_KEY_PAIR);

require_once '../includes/header.php';
?>

<h2>Admin Dashboard</h2>
<?php echo flash('success'); ?>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
    <div class="card" style="text-align: center;">
        <h3>Total Bookings</h3>
        <p style="font-size: 2rem; color: var(--primary-color); font-weight: bold;"><?php echo $total_bookings; ?></p>
    </div>
    <div class="card" style="text-align: center;">
        <h3>Total Revenue</h3>
        <p style="font-size: 2rem; color: var(--success); font-weight: bold;">₹<?php echo number_format($total_revenue ?? 0, 2); ?></p>
    </div>
</div>

<div class="card">
    <h3>Data Management</h3>
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="add_match.php" class="btn btn-primary">Add New Match</a>
        <a href="add_stadium.php" class="btn btn-primary">Add Stadium</a>
        <a href="seat_layout.php" class="btn btn-secondary">Layouts</a>
        <a href="live_monitor.php" class="btn btn-warning">Live Monitor</a>
    </div>
</div>

<div class="card">
    <h3>Upcoming Matches</h3>
    <table>
        <thead>
            <tr>
                <th>Teams</th>
                <th>Date</th>
                <th>Time</th>
                <th>Stadium</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT m.*, s.name as stadium_name FROM matches m JOIN stadiums s ON m.stadium_id = s.id ORDER BY m.match_date DESC");
            while ($row = $stmt->fetch()):
            ?>
            <tr>
                <td><?php echo htmlspecialchars($row['team_a'] . ' vs ' . $row['team_b']); ?></td>
                <td><?php echo $row['match_date']; ?></td>
                <td><?php echo $row['match_time']; ?></td>
                <td><?php echo htmlspecialchars($row['stadium_name']); ?></td>
                <td><a href="booking_stats.php?match_id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">Bookings</a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
