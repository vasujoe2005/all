<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // Insert customer
        $stmt = $pdo->prepare("
            INSERT INTO customers (name, email, phone, aadhar_number) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([
            $_POST['name'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['aadhar']
        ]);
        $customer_id = $pdo->lastInsertId();

        // Insert reservation
        $stmt = $pdo->prepare("
            INSERT INTO reservations (customer_id, table_id, reservation_date, 
                                    reservation_time, status)
            VALUES (?, ?, ?, ?, 'confirmed')
        ");
        $stmt->execute([
            $customer_id,
            $_POST['table_id'],
            $_POST['date'],
            $_POST['time']
        ]);

        // Update table status
        $stmt = $pdo->prepare("UPDATE tables SET status = 'reserved' WHERE id = ?");
        $stmt->execute([$_POST['table_id']]);

        $pdo->commit();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed - Luxury Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://dynamic-media-cdn.tripadvisor.com/media/photo-o/08/89/00/bb/the-chettinad.jpg?w=600&h=-1&s=1') no-repeat center center fixed; /* Background image */
            background-size: cover; /* Cover the entire section */
            min-height: 100vh; /* Full height */
            color: black; /* Set text color to black */
            display: flex;
            align-items: center; /* Center vertically */
            justify-content: center; /* Center horizontally */
        }
        .confirmation-box {
            background-color: rgba(255, 255, 255, 0.9); /* Less transparent */
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            max-width: 600px auto;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5); /* Shadow for depth */
        }
        h2 {
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.7); /* Text shadow for better readability */
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="confirmation-box">
            <h2 class="mb-4">Booking Confirmed!</h2>
            <p class="lead">Thank you for choosing Luxury Restaurant</p>
            <div class="booking-details mt-4">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($_POST['name']); ?></p>
                <p><strong>Date:</strong> <?php echo htmlspecialchars($_POST['date']); ?></p>
                <p><strong>Time:</strong> <?php echo htmlspecialchars($_POST['time']); ?></p>
            </div>
            <a href="index.php" class="btn btn-primary mt-4">Return to Home</a>
        </div>
    </div>
</body>
</html>
<?php
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = 'Error creating reservation: ' . $e->getMessage();
        header('Location: booking_form.php');
        exit();
    }
}
?>