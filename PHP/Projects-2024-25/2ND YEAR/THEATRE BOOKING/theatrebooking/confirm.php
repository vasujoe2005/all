<?php
include 'header.php';

// Check if the user is logged in and the request method is POST
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit();
}

// Retrieve data from the POST request
$movie_id = $_POST['movie_id'];
$shift = $_POST['shift'];
$seats = explode(',', $_POST['selected_seats']);
$user_id = $_SESSION['user_id'];

$total_price = 0;
$booking_id = uniqid(); // Generate a unique booking ID

// Insert each seat booking and calculate total price
foreach($seats as $seat) {
    $row = $seat[0];
    $price = ($row <= 'E') ? 350 : 200; // Set price based on row
    $total_price += $price; // Accumulate total price
    
    // Prepare the insert query
    $query = "INSERT INTO bookings (user_id, movie_id, shift, seat_number, price, booking_id) 
              VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iissss", $user_id, $movie_id, $shift, $seat, $price, $booking_id);
    
    // Execute the insert query
    if (!$stmt->execute()) {
        die("Error inserting seat: " . $stmt->error);
    }
}

// After inserting all seats, update the total_price for the booking
$query = "UPDATE bookings SET total_price = ? WHERE booking_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ds", $total_price, $booking_id);

// Execute the update query
if (!$stmt->execute()) {
    die("Error updating total price: " . $stmt->error);
}

// Get movie details
$query = "SELECT title FROM movies WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $movie_id);
$stmt->execute();
$result = $stmt->get_result();
$movie = $result->fetch_assoc();
?>

<div class="container mt-5">
    <h2>Booking Confirmed!</h2>
    <p>Movie: <?php echo htmlspecialchars($movie['title']); ?></p>
    <p>Show Time: <?php echo htmlspecialchars($shift); ?></p>
    <p>Seats: <?php echo nl2br(htmlspecialchars(implode(', ', $seats))); ?></p>
    <p>Total Amount: ₹<?php echo htmlspecialchars(number_format($total_price, 2)); ?></p>
    <p>Booking ID: <?php echo htmlspecialchars($booking_id); ?></p>
    <a href="booking_confirmation.php?booking_id=<?php echo $booking_id; ?>" class="btn btn-primary">View Confirmation</a>
</div>

<?php include 'footer.php'; ?>