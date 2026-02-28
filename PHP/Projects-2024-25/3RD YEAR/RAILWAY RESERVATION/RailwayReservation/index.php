<?php
session_start();
require_once 'config.php';

// Get all sources and destinations
$sql = "SELECT DISTINCT source FROM trains";
$sources = $conn->query($sql);

$sql = "SELECT DISTINCT destination FROM trains";
$destinations = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Railway Reservation and Status Monitoring System</title>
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
        <!-- Header Image -->
        <img src="https://swarajya.gumlet.io/swarajya%2F2023-06%2F9e357daf-efad-4ca1-9614-9301f3345574%2Fimg4.png?w=1200&ar=40%3A21&auto=format%2Ccompress&ogImage=true&mode=crop&enlarge=true&overlay=false&overlay_position=bottom&overlay_width=100" alt="Railway Banner" class="header-image"> <!-- Replace with your image path -->

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Railway Reservation System</h2>
            <div>
                <?php if (isset($_SESSION['user_name'])): ?>
                    <span class="me-3">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
                    <a href="booking_history.php" class="btn btn-info">My Bookings</a>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-info">Login</a>
                    <a href="signup.php" class="btn btn-success">Signup</a>
                <?php endif; ?>
            </div>
        </div>

        <form action="search_trains.php" method="POST">
            <div class="mb-3">
                <label>Source:</label>
                <select name="source" class="form-control" required>
                    <option value="">Select Source</option>
                    <?php while($row = $sources->fetch_assoc()): ?>
                        <option value="<?php echo $row['source']; ?>"><?php echo $row['source']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label>Destination:</label>
                <select name="destination" class="form-control" required>
                    <option value="">Select Destination</option>
                    <?php while($row = $destinations->fetch_assoc()): ?>
                        <option value="<?php echo $row['destination']; ?>"><?php echo $row['destination']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label>Travel Date:</label>
                <input type="date" name="travel_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Search Trains</button>
                <a href="track_status.php" class="btn btn-secondary">Track Status</a>
            </div>
        </form>
    </div>
</body>
</html>