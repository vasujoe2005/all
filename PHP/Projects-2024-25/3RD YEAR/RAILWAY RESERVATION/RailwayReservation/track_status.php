<?php
session_start();
require_once 'config.php';

// Fetch all sources and destinations for dropdowns
$sources = $conn->query("SELECT DISTINCT source FROM trains");
$destinations = $conn->query("SELECT DISTINCT destination FROM trains");

// Initialize result variable
$result = null;

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $source = $conn->real_escape_string($_POST['source']);
    $destination = $conn->real_escape_string($_POST['destination']);
    $travel_date = $conn->real_escape_string($_POST['travel_date']);

    $sql = "SELECT t.train_name, s.class_type, s.total_seats, COALESCE(SUM(b.seats_booked), 0) AS booked_seats, (s.total_seats - COALESCE(SUM(b.seats_booked), 0)) AS available_seats
            FROM trains t
            JOIN seats s ON t.train_id = s.train_id
            LEFT JOIN bookings b ON s.train_id = b.train_id AND b.travel_date = '$travel_date' AND b.class_type = s.class_type
            WHERE t.source = '$source' AND t.destination = '$destination'
            GROUP BY t.train_name, s.class_type
            ORDER BY t.train_name, s.class_type";

    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Seat Availability</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                    <a href="admin_dashboard.php" class="btn btn-secondary">Back</a>
                <?php else: ?>
                    <a href="index.php" class="btn btn-success">Home</a>
                <?php endif; ?>
            </div>
        </div>
        <h2>Seat Availability</h2>
        <form method="post" action="track_status.php">
            <div class="mb-3">
                <label for="source" class="form-label">Source:</label>
                <select class="form-control" id="source" name="source" required>
                    <option value="">Select Source</option>
                    <?php while ($row = $sources->fetch_assoc()): ?>
                        <option value="<?php echo $row['source']; ?>"><?php echo $row['source']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="destination" class="form-label">Destination:</label>
                <select class="form-control" id="destination" name="destination" required>
                    <option value="">Select Destination</option>
                    <?php while ($row = $destinations->fetch_assoc()): ?>
                        <option value="<?php echo $row['destination']; ?>"><?php echo $row['destination']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="travel_date" class="form-label">Travel Date:</label>
                <input type="date" class="form-control" id="travel_date" name="travel_date" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            <button type="submit" class="btn btn-primary">Check Availability</button>
        </form>

        <?php if ($result && $result->num_rows > 0): ?>
            <table class="table mt-5">
                <thead>
                    <tr>
                        <th>Train</th>
                        <th>Class</th>
                        <th>Total Seats</th>
                        <th>Booked Seats</th>
                        <th>Available Seats</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['train_name']); ?></td>
                            <td><?php echo ucfirst(htmlspecialchars($row['class_type'])); ?></td>
                            <td><?php echo htmlspecialchars($row['total_seats']); ?></td>
                            <td><?php echo htmlspecialchars($row['booked_seats']); ?></td>
                            <td><?php echo htmlspecialchars($row['available_seats']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <p>No trains found for the given route and date.</p>
        <?php endif; ?>
    </div>
</body>
</html>