<?php
// booking_history.php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT b.*, t.train_name, t.source, t.destination, p.price 
        FROM bookings b
        JOIN trains t ON b.train_id = t.train_id
        JOIN ticket_prices p ON b.train_id = p.train_id AND b.class_type = p.class_type
        WHERE b.user_id = $user_id
        ORDER BY b.booking_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>My Bookings</h2>
        <?php if ($result->num_rows > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Booking Date</th>
                        <th>Train</th>
                        <th>Route</th>
                        <th>Travel Date</th>
                        <th>Class</th>
                        <th>Seats</th>
                        <th>Price per Ticket</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('d-m-Y', strtotime($row['booking_date'])); ?></td>
                            <td><?php echo $row['train_name']; ?></td>
                            <td><?php echo $row['source'] . ' to ' . $row['destination']; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row['travel_date'])); ?></td>
                            <td><?php echo ucfirst($row['class_type']); ?></td>
                            <td><?php echo $row['seats_booked']; ?></td>
                            <td>₹<?php echo number_format($row['price'], 2); ?></td>
                            <td>₹<?php echo number_format($row['seats_booked'] * $row['price'], 2); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No booking history found.</p>
        <?php endif; ?>
        <a href="index.php" class="btn btn-primary">Book New Ticket</a>
    </div>
</body>
</html>