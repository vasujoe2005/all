<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['seats']) || empty($_POST['match_id'])) {
    header("Location: matches.php");
    exit();
}

$match_id = $_POST['match_id'];
$seat_ids = $_POST['seats'];

// Calculate total
$stmt = $pdo->prepare("SELECT price FROM seats WHERE id = ?");
$total_amount = 0;
foreach ($seat_ids as $sid) {
    $stmt->execute([$sid]);
    $price = $stmt->fetchColumn();
    $total_amount += $price;
}

// Processing Payment (Mock)
if (isset($_POST['confirm_payment'])) {
    try {
        $pdo->beginTransaction();

        // 1. Create Booking
        $booking_stmt = $pdo->prepare("INSERT INTO bookings (user_id, match_id, total_amount) VALUES (?, ?, ?)");
        $booking_stmt->execute([$_SESSION['user_id'], $match_id, $total_amount]);
        $booking_id = $pdo->lastInsertId();

        // 2. Insert Booked Seats (check for double booking here ideally by using the unique constraint logic or select for update)
        $seat_stmt = $pdo->prepare("INSERT INTO booked_seats (booking_id, seat_id) VALUES (?, ?)");
        
        foreach ($seat_ids as $sid) {
            // Very basic check to see if already booked to prevent error
            $check = $pdo->prepare("SELECT * FROM booked_seats WHERE seat_id = ? AND booking_id IN (SELECT id FROM bookings WHERE match_id = ?)");
            // Actually, querying just booked_seats + match context is tricky without joining. 
            // In this schema, `booked_seats` links to `bookings` which is linked to `match`.
            // A seat is unique to a stadium. A match is at a stadium. 
            // So we need to check if ANY booking for THIS match has THIS seat.
            // However, a simpler unique constraint in `booked_seats` isnt enough because `booked_seats` is (booking_id, seat_id).
            // A seat can be booked for different matches? 
            // Wait, seats are physical. If match A is at 2PM, and Match B is next week, the seat can be booked for both.
            // So we check if this seat is booked for THIS match.
            
            $check_sql = "
                SELECT 1 
                FROM booked_seats bs
                JOIN bookings b ON bs.booking_id = b.id
                WHERE bs.seat_id = ? AND b.match_id = ?
            ";
            $check_stmt = $pdo->prepare($check_sql);
            $check_stmt->execute([$sid, $match_id]);
            
            if ($check_stmt->fetch()) {
                throw new Exception("One of the seats has just been booked by someone else.");
            }

            $seat_stmt->execute([$booking_id, $sid]);
        }

        $pdo->commit();
        flash('success', 'Booking Confirmed!');
        header("Location: ticket.php?id=$booking_id");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        flash('error', "Booking Failed: " . $e->getMessage());
        header("Location: matches.php"); // OR back to seat selection
        exit();
    }
}

require_once '../includes/header.php';
?>

<div class="card" style="max-width: 500px; margin: 2rem auto; text-align: center;">
    <h2>Payment Gateway</h2>
    <p>Complete your transaction securely.</p>
    <div style="margin: 2rem 0; font-size: 1.5rem;">
        Total Amount: <span style="font-weight: bold; color: var(--success);">₹<?php echo number_format($total_amount, 2); ?></span>
    </div>

    <!-- Mock Payment Form -->
    <form method="POST">
        <input type="hidden" name="match_id" value="<?php echo $match_id; ?>">
        <?php foreach ($seat_ids as $sid): ?>
            <input type="hidden" name="seats[]" value="<?php echo $sid; ?>">
        <?php endforeach; ?>
        <input type="hidden" name="confirm_payment" value="1">

        <div class="form-group" style="text-align: left;">
            <label>Card Number (Mock)</label>
            <input type="text" class="form-control" value="1234 5678 1234 5678" readonly>
        </div>
        <div style="display: flex; gap: 10px; margin-bottom: 20px;">
            <div style="flex: 1; text-align: left;">
                <label>Expiry</label>
                <input type="text" class="form-control" value="12/28" readonly>
            </div>
            <div style="flex: 1; text-align: left;">
                <label>CVV</label>
                <input type="text" class="form-control" value="123" readonly>
            </div>
        </div>

        <button type="submit" class="btn btn-success btn-block">Pay Now</button>
        <a href="matches.php" class="btn btn-secondary btn-block" style="margin-top: 10px;">Cancel</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
