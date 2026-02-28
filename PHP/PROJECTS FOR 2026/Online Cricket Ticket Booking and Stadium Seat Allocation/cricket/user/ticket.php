<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
requireLogin();

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$booking_id = $_GET['id'];
$stmt = $pdo->prepare("
    SELECT b.*, m.team_a, m.team_b, m.match_date, m.match_time, s.name as stadium_name, s.location, u.name as user_name
    FROM bookings b
    JOIN matches m ON b.match_id = m.id
    JOIN stadiums s ON m.stadium_id = s.id
    JOIN users u ON b.user_id = u.id
    WHERE b.id = ? AND b.user_id = ?
");
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $stmt->fetch();

if (!$booking) {
    die("Ticket not found or access denied.");
}

$seats_stmt = $pdo->prepare("
    SELECT s.seat_number, s.zone 
    FROM booked_seats bs 
    JOIN seats s ON bs.seat_id = s.id 
    WHERE bs.booking_id = ?
");
$seats_stmt->execute([$booking_id]);
$seats = $seats_stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="ticket-container" id="printableTicket" style="max-width: 600px; margin: 2rem auto; background: white; border: 1px solid #ddd; border-top: 5px solid var(--primary-color);">
    <div style="padding: 2rem; text-align: center; border-bottom: 1px dashed #ddd;">
        <h1 style="color: var(--primary-color); font-size: 1.5rem;">🏏 Online Cricket Ticket Booking and Stadium Seat Allocation</h1>
        <p>E-Ticket System</p>
    </div>
    
    <div style="padding: 2rem;">
        <h2 style="text-align: center; margin-bottom: 1rem;"><?php echo htmlspecialchars($booking['team_a']); ?> VS <?php echo htmlspecialchars($booking['team_b']); ?></h2>
        
        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
            <div>
                <strong>Date & Time</strong><br>
                <?php echo date('d M Y', strtotime($booking['match_date'])); ?> at <?php echo date('h:i A', strtotime($booking['match_time'])); ?>
            </div>
            <div style="text-align: right;">
                <strong>Venue</strong><br>
                <?php echo htmlspecialchars($booking['stadium_name']); ?><br>
                <?php echo htmlspecialchars($booking['location']); ?>
            </div>
        </div>

        <div style="background: #f9f9f9; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
            <strong>Seats:</strong> 
            <?php 
                $seat_list = array_map(function($s) { return $s['zone'] . '-' . $s['seat_number']; }, $seats);
                echo implode(', ', $seat_list); 
            ?>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <strong>Booking ID:</strong> #<?php echo $booking['id']; ?><br>
                <strong>Booked By:</strong> <?php echo htmlspecialchars($booking['user_name']); ?>
            </div>
            <!-- Mock QR Code -->
            <div style="width: 80px; height: 80px; background: #000;"></div>
        </div>
    </div>
    
    <div style="background: var(--primary-color); color: white; padding: 1rem; text-align: center; font-weight: bold;">
        TOTAL PAID: ₹<?php echo number_format($booking['total_amount'], 2); ?>
    </div>
</div>

<div style="text-align: center; margin-bottom: 2rem;">
    <button onclick="window.print()" class="btn btn-primary">🖨️ Print Ticket</button>
    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #printableTicket, #printableTicket * {
        visibility: visible;
    }
    #printableTicket {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        border: none;
    }
    .btn { display: none; }
}
</style>

<?php require_once '../includes/footer.php'; ?>
