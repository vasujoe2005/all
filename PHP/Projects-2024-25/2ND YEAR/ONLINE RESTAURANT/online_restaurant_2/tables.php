<?php
session_start();
require_once 'config/database.php';
require_once 'check_availability.php';

if (!isset($_POST['date']) || !isset($_POST['time'])) {
    header('Location: date_time_select.php');
    exit();
}

$date = $_POST['date'];
$time = $_POST['time'];

// Validate restaurant hours (11:00 - 22:00)
$bookingHour = (int)substr($time, 0, 2);
if ($bookingHour < 11 || $bookingHour >= 22) {
    $_SESSION['error'] = 'Please select a time between 11:00 AM and 10:00 PM';
    header('Location: date_time_select.php');
    exit();
}

$tableAvailability = new TableAvailability($pdo);
$available_tables = $tableAvailability->getAvailableTables($date, $time);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Tables - Luxury Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://dynamic-media-cdn.tripadvisor.com/media/photo-o/08/89/00/bb/the-chettinad.jpg?w=600&h=-1&s=1') no-repeat center center fixed; /* Background image */
            background-size: cover; /* Cover the entire section */
            min-height: 100vh; /* Full height */
            color: black; /* Set text color to black */
        }
        .container {
            padding: 50px 0; /* Add padding to the container */
        }
        .booking-time {
            background-color: rgba(255, 255, 255, 0.9); /* Less transparent */
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .no-tables {
            text-align: center;
            padding: 50px;
            background-color: rgba(255, 255, 255, 0.9); /* Less transparent */
            border-radius: 10px;
        }
        .table-item {
            cursor: pointer;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 15px;
            margin: 10px;
            text-align: center;
            transition: background-color 0.3s;
            background-color: rgba(255, 255, 255, 0.8); /* Slightly transparent */
        }
        .table-item.selected {
            background-color: #007bff;
            color: white;
        }
        .table-icon {
            width: 200px; /* Adjust size as needed */
            height: 200px; /* Adjust size as needed */
        }
        h2 {
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.7); /* Text shadow for better readability */
        }
    </style>
</head>
<body>
    <div class="container restaurant-layout">
        <div class="booking-time text-center mb-4">
                    <h2 class="text-center mb-3"  >Available Tables</h2>
        </div>
        <div class="booking-time text-center mb-4">
            <h5>Selected Date & Time:</h5>
            <p class="mb-0">
                <?php 
                echo date('F d, Y', strtotime($date)) . ' at ' . 
                     date('h:i A', strtotime($time)) . ' - ' . 
                     date('h:i A', strtotime($time . ' +1 hour')); 
                ?>
            </p>
        </div>
        
        <?php if (empty($available_tables)): ?>
            <div class="no-tables">
                <h4>No tables available for the selected time</h4>
                <a href="date_time_select.php" class="btn btn-primary mt-3">Choose Different Time</a>
            </div>
        <?php else: ?>
            <form action="booking_form.php" method="POST">
                <input type="hidden" name="date" value="<?php echo $date; ?>">
                <input type="hidden" name="time" value="<?php echo $time; ?>">
                
                <div class="table-container d-flex flex-wrap justify-content-center">
                <?php 
                // Sort available tables by table_number if not already sorted
                usort($available_tables, function($a, $b) {
                    return $a['table_number'] <=> $b['table_number'];
                });

                foreach($available_tables as $table): 
                    // Format table number as T1, T2, etc.
                    $formattedTableNumber = 'Table ' . $table['table_number']; 
                ?>
                    <div class="table-item" onclick="selectTable(<?php echo $table['id']; ?>)">
                        <h4><?php echo $formattedTableNumber; ?></h4>
                        <p>Seats: <?php echo $table['capacity']; ?> persons</p>
                        <input type="radio" name="table_id" value="<?php echo $table['id']; ?>" 
                            style="display: none;" required>
                    </div>
                <?php endforeach; ?>
            </div>
                
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Continue Booking</button>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <script>
        function selectTable(tableId) {
            document.querySelectorAll('.table-item').forEach(item => {
                item.classList.remove('selected');
            });
            const tableElement = document.querySelector(`input[value="${tableId}"]`).parentElement;
            tableElement.classList.add('selected');
            document.querySelector(`input[value="${tableId}"]`).checked = true;
        }
    </script>
</body>
</html>