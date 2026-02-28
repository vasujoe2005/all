<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header("Location: login.php?role=client");
    exit();
}
include 'db_connection.php';

// Handle booking cancellation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cancel_booking'])) {
    $booking_id = $_POST['booking_id'];
    $stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND client_id = ? AND status = 'pending'");
    $stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
    if ($stmt->execute()) {
        $_SESSION['success'] = "Booking cancelled successfully.";
    } else {
        $_SESSION['error'] = "Failed to cancel booking.";
    }
    header("Location: client_bookings.php");
    exit();
}

// Get client's bookings
$stmt = $conn->prepare("SELECT b.id, b.booking_date, b.booking_time, b.status, b.notes, b.created_at, u.name as worker_name, c.name as category_name
                        FROM bookings b
                        JOIN users u ON b.worker_id = u.id
                        JOIN categories c ON b.category_id = c.id
                        WHERE b.client_id = ?
                        ORDER BY b.created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$bookings = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        .nav h1 {
            color: #333;
            font-weight: 300;
        }
        .nav .user-info {
            color: #666;
            font-size: 14px;
        }
        .main-content {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .back-link:hover {
            color: #764ba2;
            transform: translateX(-5px);
        }
        .bookings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
        }
        .booking-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .booking-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        .booking-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }
        .booking-header h3 {
            margin-bottom: 5px;
            font-weight: 300;
        }
        .booking-header .category {
            font-size: 14px;
            opacity: 0.9;
        }
        .booking-content {
            padding: 20px;
        }
        .booking-detail {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .booking-detail:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 500;
            color: #666;
        }
        .detail-value {
            color: #333;
        }
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            color: white;
            font-weight: 500;
            font-size: 12px;
            text-transform: uppercase;
            display: inline-block;
        }
        .status.pending { background-color: #ffa726; }
        .status.accepted { background-color: #2ed573; }
        .status.completed { background-color: #3742fa; }
        .status.cancelled { background-color: #ff4757; }
        .cancel-btn {
            background: linear-gradient(135deg, #ff4757 0%, #ff3838 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            margin-top: 15px;
            width: 100%;
            transition: all 0.3s ease;
        }
        .cancel-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 71, 87, 0.3);
        }
        .no-bookings {
            text-align: center;
            color: #666;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            font-style: italic;
        }
        .success {
            background: linear-gradient(135deg, #2ed573 0%, #1e90ff 100%);
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .error {
            background: linear-gradient(135deg, #ff4757 0%, #ff3838 100%);
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 500;
        }
        @media (max-width: 768px) {
            .nav {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            .main-content {
                margin: 20px auto;
            }
            .bookings-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <h1>My Bookings</h1>
        <div class="user-info">Welcome, <?php echo $_SESSION['username']; ?></div>
    </nav>

    <div class="main-content">
        <a href="client_dashboard.php" class="back-link" style="color: white; text-decoration: none; font-weight: bold;"
   onmouseover="this.style.color='#cccccc';"
   onmouseout="this.style.color='white';">&larr; Back to Dashboard</a>

        <?php
        if (isset($_SESSION['success'])) {
            echo '<div class="success">' . $_SESSION['success'] . '</div>';
            unset($_SESSION['success']);
        }
        if (isset($_SESSION['error'])) {
            echo '<div class="error">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <?php if ($bookings->num_rows > 0): ?>
            <div class="bookings-grid">
                <?php while ($booking = $bookings->fetch_assoc()): ?>
                    <div class="booking-card">
                        <div class="booking-header">
                            <h3><?php echo htmlspecialchars($booking['worker_name']); ?></h3>
                            <div class="category"><?php echo htmlspecialchars($booking['category_name']); ?></div>
                        </div>
                        <div class="booking-content">
                            <div class="booking-detail">
                                <span class="detail-label">Date & Time:</span>
                                <span class="detail-value"><?php echo htmlspecialchars($booking['booking_date'] . ' ' . $booking['booking_time']); ?></span>
                            </div>
                            <div class="booking-detail">
                                <span class="detail-label">Status:</span>
                                <span class="status <?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span>
                            </div>
                            <div class="booking-detail">
                                <span class="detail-label">Booked on:</span>
                                <span class="detail-value"><?php echo htmlspecialchars(date('M d, Y H:i', strtotime($booking['created_at']))); ?></span>
                            </div>
                            <?php if ($booking['notes']): ?>
                                <div class="booking-detail">
                                    <span class="detail-label">Notes:</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($booking['notes']); ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if ($booking['status'] == 'pending'): ?>
                                <form method="post">
                                    <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                    <button type="submit" name="cancel_booking" class="cancel-btn" onclick="return confirm('Are you sure you want to cancel this booking?')">Cancel Booking</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-bookings">You haven't made any bookings yet.</div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>
