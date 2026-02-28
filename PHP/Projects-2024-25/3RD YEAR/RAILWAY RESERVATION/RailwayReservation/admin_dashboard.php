<?php
session_start();
require_once 'config.php';

// Check if the user is logged in as admin
/*if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] !== 'admin') {
    header('Location: login.php');
    exit();
}*/

// Default view
$current_view = 'future_bookings';
if (isset($_GET['view'])) {
    $current_view = $_GET['view'];
}

// Handle booking cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking'])) {
    $booking_id = (int)$_POST['booking_id'];
    $conn->begin_transaction();
    try {
        // Delete the booking
        $delete_query = "DELETE FROM bookings WHERE booking_id = $booking_id";
        if ($conn->query($delete_query)) {
            $conn->commit();
            $message = "Booking cancelled successfully!";
        } else {
            throw new Exception("Cancellation failed");
        }
    } catch (Exception $e) {
        $conn->rollback();
        $message = "Error: " . $e->getMessage();
    }
}

// Function to get the appropriate bookings based on the current view
function getBookings($conn, $view) {
    $today = date('Y-m-d');
    
    if ($view === 'future_bookings') {
        $query = "SELECT b.booking_id, b.train_id, b.travel_date, b.class_type, b.seats_booked, u.name AS user_name
                  FROM bookings b
                  JOIN users u ON b.user_id = u.user_id
                  WHERE b.travel_date >= '$today'
                  ORDER BY b.travel_date ASC";
    } else {
        $query = "SELECT b.booking_id, b.train_id, b.travel_date, b.class_type, b.seats_booked, u.name AS user_name
                  FROM bookings b
                  JOIN users u ON b.user_id = u.user_id
                  ORDER BY b.travel_date ASC";
    }
    
    return $conn->query($query);
}

// Get bookings based on the current view
$bookings_result = getBookings($conn, $current_view);

// Fetch all trains for the train and seat count section
$trains_query = "SELECT train_id, train_name FROM trains";
$trains_result = $conn->query($trains_query);

// Fetch all users with role 'user'
$users_query = "SELECT user_id, name, phone FROM users WHERE role = 'user' OR role IS NULL";
$users_result = $conn->query($users_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .header-image {
            width: 100%; /* Make the image full width */
            height: 32vh; /* Set height to fill the viewport height */
            object-fit: cover;/* Maintain aspect ratio */
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <img src="https://swarajya.gumlet.io/swarajya%2F2023-06%2F9e357daf-efad-4ca1-9614-9301f3345574%2Fimg4.png?w=1200&ar=40%3A21&auto=format%2Ccompress&ogImage=true&mode=crop&enlarge=true&overlay=false&overlay_position=bottom&overlay_width=100" alt="Railway Banner" class="header-image"> <!-- Replace with your image path -->

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Admin Dashboard</h2>
            <a href="logout.php" class="btn btn-outline-danger">Logout</a>
        </div>
        
        <?php if (isset($message)): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="btn-group mb-4">
            <a href="?view=future_bookings" class="btn btn-primary <?php echo $current_view === 'future_bookings' ? 'active' : ''; ?>">Bookings</a>
            <a href="track_status.php" class="btn btn-primary">Track Status</a>
            <a href="?view=user_details" class="btn btn-primary <?php echo $current_view === 'user_details' ? 'active' : ''; ?>">User Details</a>
        </div>

        <?php if ($current_view === 'future_bookings' || $current_view === 'all_bookings'): ?>
            <h4><?php echo $current_view === 'future_bookings' ? 'Bookings' : 'All Bookings'; ?></h4>
            <table class="table">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Train ID</th>
                        <th>Travel Date</th>
                        <th>Class Type</th>
                        <th>Seats Booked</th>
                        <th>User Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($bookings_result->num_rows > 0): ?>
                        <?php while ($row = $bookings_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['booking_id']; ?></td>
                                <td><?php echo $row['train_id']; ?></td>
                                <td><?php echo $row['travel_date']; ?></td>
                                <td><?php echo $row['class_type']; ?></td>
                                <td><?php echo $row['seats_booked']; ?></td>
                                <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
                                        <button type="submit" name="cancel_booking" class="btn btn-danger">Cancel</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">No bookings found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if ($current_view === 'user_details'): ?>
            <h4>User Details</h4>
            <table class="table">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($users_result->num_rows > 0): ?>
                        <?php while ($user = $users_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $user['user_id']; ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['phone']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">No users found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>

        
    </div>
</body>
</html>