<?php
include 'header.php';

// Check if booking_id is set in the URL
if (!isset($_GET['booking_id'])) {
    die("Booking ID is required.");
}

$booking_id = $_GET['booking_id'];

// Use prepared statements to prevent SQL injection
$stmt = $conn->prepare("SELECT b.*, m.title FROM bookings b 
                         JOIN movies m ON b.movie_id = m.id 
                         WHERE b.booking_id = ?");
$stmt->bind_param("s", $booking_id);
$stmt->execute();
$result = $stmt->get_result();

// Initialize an array to hold seat numbers
$seats = [];
$booking = null;
$total_price = 0; // Initialize total price

// Fetch all bookings for the given booking_id
while ($row = $result->fetch_assoc()) {
    $booking = $row; // Store the booking details
    $seats[] = $row['seat_number']; // Collect seat numbers

    // Calculate the price based on the seat category
    $row_letter = $row['seat_number'][0]; // Get the row letter (A, B, C, etc.)
    if ($row_letter >= 'A' && $row_letter <= 'E') {
        $total_price += 350; // Price for rows A to E
    } else {
        $total_price += 200; // Price for rows F to J
    }
}

// Convert the array of seats into a comma-separated string
$seat_list = implode(', ', $seats);
?>

<div class="container mt-5">
    <div class="card">
        <div class="card-body text-center">
            <h2 class="card-title text-success mb-4">Booking Confirmed!</h2>
            <div class="booking-details">
                <h4>Booking Details</h4>
                <p><strong>Movie:</strong> <?php echo htmlspecialchars($booking['title']); ?></p>
                <p><strong>Show Time:</strong> <?php echo htmlspecialchars($booking['shift']); ?></p>
                <p><strong>Date:</strong> <?php echo htmlspecialchars($booking['booking_date']); ?></p> <!-- Display the booking date -->
                <p><strong>Seats:</strong> <?php echo nl2br(htmlspecialchars($seat_list)); ?></p>
                <p><strong>Booking ID:</strong> <?php echo htmlspecialchars($booking['booking_id']); ?></p>
                <p><strong>Total Amount:</strong> ₹<?php echo htmlspecialchars(number_format($total_price, 2)); ?></p>
                <hr>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($booking['name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($booking['email']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($booking['phone']); ?></p>
            </div>
            <div class="mt-4">
                <a href="movie_display.php" class="btn btn-primary">Back to Home</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>