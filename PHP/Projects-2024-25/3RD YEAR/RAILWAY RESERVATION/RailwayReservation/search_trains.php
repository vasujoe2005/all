<!DOCTYPE html>
<html lang="en">
<head>
    <title>Available Trains</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .seat-layout {
            margin: 20px 0;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
        }
        .seat-row {
            display: flex;
            justify-content: center;
            margin-bottom: 10px;
        }
        .seat {
            width: 40px;
            height: 40px;
            margin: 5px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .seat.available {
            background: #28a745;
            color: white;
        }
        .seat.booked {
            background: #dc3545;
            color: white;
            cursor: not-allowed;
        }
        .legend {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
        .legend-item {
            margin: 0 10px;
            display: flex;
            align-items: center;
        }
        .legend-color {
            width: 20px;
            height: 20px;
            margin-right: 5px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Available Trains</h2>
            <div>
                <a href="booking_history.php" class="btn btn-info">My Bookings</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>

        <div class="legend">
            <div class="legend-item">
                <div class="legend-color" style="background: #28a745"></div>
                <span>Available</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background: #dc3545"></div>
                <span>Booked</span>
            </div>
        </div>

        <?php
        session_start();
        require_once 'config.php';

        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $source = $conn->real_escape_string($_POST['source']);
            $destination = $conn->real_escape_string($_POST['destination']);
            $travel_date = $conn->real_escape_string($_POST['travel_date']);

            // Updated SQL query to properly calculate available seats by grouping bookings
            $sql = "SELECT t.*, s.class_type, s.total_seats, p.price,
                    COALESCE(SUM(b.seats_booked), 0) as booked_seats,
                    (s.total_seats - COALESCE(SUM(b.seats_booked), 0)) as available_seats
                    FROM trains t
                    JOIN seats s ON t.train_id = s.train_id
                    JOIN ticket_prices p ON t.train_id = p.train_id AND s.class_type = p.class_type
                    LEFT JOIN bookings b ON t.train_id = b.train_id 
                        AND b.travel_date = '$travel_date'
                        AND b.class_type = s.class_type
                    WHERE t.source = '$source' 
                    AND t.destination = '$destination'
                    GROUP BY t.train_id, s.class_type
                    ORDER BY 
                        CASE 
                            WHEN s.class_type = 'first' THEN 1
                            WHEN s.class_type = 'second' THEN 2
                            WHEN s.class_type = 'reserved' THEN 3
                            WHEN s.class_type = 'unreserved' THEN 4
                        END";

            $result = $conn->query($sql);
        }

        function generateSeatLayout($total, $booked, $class_type) {
            $layout = '<div class="seat-layout">';
            $seats_per_row = ($class_type == 'first') ? 2 : 4;
            
            for ($i = 1; $i <= $total; $i++) {
                if ($i % $seats_per_row == 1) {
                    $layout .= '<div class="seat-row">';
                }
                
                $status = ($i <= $booked) ? 'booked' : 'available';
                // Add seat number inside each seat for better visualization
                $layout .= "<div class='seat $status' title='Seat $i'></div>";
                
                if ($i % $seats_per_row == 0 || $i == $total) {
                    $layout .= '</div>';
                }
            }
            
            $layout .= '</div>';
            return $layout;
        }

        $displayed_trains = [];
        ?>

        <?php if (isset($result) && $result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <?php $train_class_key = $row['train_id'] . '_' . $row['class_type']; ?>
                <?php if (!in_array($train_class_key, $displayed_trains)): ?>
                    <?php $displayed_trains[] = $train_class_key; ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><?php echo $row['train_name']; ?> - <?php echo ucfirst($row['class_type']); ?> Class</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p>Price per ticket: ₹<?php echo number_format($row['price'], 2); ?></p>
                                    <p>Available Seats: <?php echo $row['available_seats']; ?> / <?php echo $row['total_seats']; ?></p>
                                    <?php if ($row['available_seats'] > 0): ?>
                                        <form action="book_ticket.php" method="POST">
                                            <input type="hidden" name="train_id" value="<?php echo $row['train_id']; ?>">
                                            <input type="hidden" name="class_type" value="<?php echo $row['class_type']; ?>">
                                            <input type="hidden" name="travel_date" value="<?php echo $travel_date; ?>">
                                            <div class="input-group mb-3">
                                                <input type="number" name="seats_to_book" class="form-control" min="1" max="<?php echo $row['available_seats']; ?>" placeholder="Number of seats to book" required>
                                                <button type="submit" class="btn btn-primary">Book Ticket</button>
                                            </div>
                                        </form>
                                    <?php else: ?>
                                        <p class="text-danger">Sorry, this train is fully booked.</p>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <?php echo generateSeatLayout($row['total_seats'], $row['booked_seats'], $row['class_type']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="alert alert-info">No trains found.</div>
        <?php endif; ?>
    </div>
</body>
</html>