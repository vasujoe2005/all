<?php
session_start();

if (!isset($_POST['table_id']) || !isset($_POST['date']) || !isset($_POST['time'])) {
    header('Location: tables.php');
    exit();
}

$table_id = $_POST['table_id'];
$selected_date = $_POST['date'];
$selected_time = $_POST['time'];

// Get table details from database
require_once 'config/database.php';
$stmt = $pdo->prepare("SELECT table_number, capacity FROM tables WHERE id = ?");
$stmt->execute([$table_id]);
$table = $stmt->fetch();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Booking - Luxury Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://dynamic-media-cdn.tripadvisor.com/media/photo-o/08/89/00/bb/the-chettinad.jpg?w=600&h=-1&s=1') no-repeat center center fixed; /* Background image */
            background-size: cover; /* Cover the entire section */
            min-height: 100vh; /* Full height */
            color: black; /* Set text color to black */
        }
        .booking-form {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.9); /* Less transparent */
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5); /* Shadow for depth */
        }
        .form-control {
            background-color: rgba(255, 255, 255, 0.8); /* Less transparent */
            border: 1px solid rgba(255, 255, 255, 0.5); /* Slightly visible border */
            color: black; /* Set input text color to black */
        }
        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.9); /* Focus state */
            color: black; /* Set input text color to black on focus */
        }
        .form-control::placeholder {
            color: rgba(0, 0, 0, 0.7); /* Placeholder color */
        }
        .booking-details {
            background-color: rgba(255, 255, 255, 0.1); /* Slightly transparent */
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        h2 {
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.7); /* Text shadow for better readability */
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="booking-form">
            <h2 class="text-center mb-4">Complete Your Reservation</h2>
            
            <div class="booking-details">
                <h5>Booking Details:</h5>
                <p><strong>Table Number:</strong> <?php echo htmlspecialchars($table['table_number']); ?></p>
                <p><strong>Seating Capacity:</strong> <?php echo htmlspecialchars($table['capacity']); ?> persons</p>
                <p><strong>Date:</strong> <?php echo date('F d, Y', strtotime($selected_date)); ?></p>
                <p><strong>Time:</strong> <?php echo date('h:i A', strtotime($selected_time)); ?></p>
            </div>

            <form action="confirm_booking.php" method="POST">
                <input type="hidden" name="table_id" value="<?php echo htmlspecialchars($table_id); ?>">
                <input type="hidden" name="date" value="<?php echo htmlspecialchars($selected_date); ?>">
                <input type="hidden" name="time" value="<?php echo htmlspecialchars($selected_time); ?>">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" name="phone" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Aadhar Number</label>
                    <input type="text" class="form-control" name="aadhar" 
                           pattern="[0-9]{12}" title="12-digit Aadhar number" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" required>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-lg">Confirm Booking</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>