<?php


include 'header.php';
include 'config.php'; // Ensure this path is correct

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

$user_id = $_SESSION['user_id'];

// Query to fetch the user's booking history
$query = "SELECT b.*, m.title FROM bookings b 
          JOIN movies m ON b.movie_id = m.id 
          WHERE b.user_id = ? 
          ORDER BY b.booking_date DESC"; // Order by booking date
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
    <h2 class="mb-4 text-center">Purchase History</h2>
    <?php if (count($bookings) > 0): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Movie Title</th>
                    <th>Seats</th>
                    <th>Booking Date</th>
                    <th>Total Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($booking['id']); ?></td>
                        <td><?php echo htmlspecialchars($booking['title']); ?></td>
                        <td><?php echo htmlspecialchars($booking['seats']); ?></td>
                        <td><?php echo htmlspecialchars($booking['booking_date']); ?></td>
                        <td>₹<?php echo htmlspecialchars(number_format($booking['total_amount'], 2)); ?></td> <!-- Assuming total_amount is stored in the bookings table -->
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">No purchase history found.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>