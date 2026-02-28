<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header("Location: login.php?role=client");
    exit();
}
include 'db_connection.php';

$booking_id = isset($_GET['booking_id']) ? $_GET['booking_id'] : null;
$booking = null;

if ($booking_id) {
    // Get booking details
    $stmt = $conn->prepare("SELECT b.id, b.booking_date, b.booking_time, b.status, u.name as worker_name, c.name as category_name
                            FROM bookings b
                            JOIN users u ON b.worker_id = u.id
                            JOIN categories c ON b.category_id = c.id
                            WHERE b.id = ? AND b.client_id = ? AND b.status = 'completed'");
    $stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();

    // Check if feedback already exists
    $stmt = $conn->prepare("SELECT id FROM feedback WHERE booking_id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $feedback_exists = $stmt->get_result()->num_rows > 0;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_feedback'])) {
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    $stmt = $conn->prepare("INSERT INTO feedback (booking_id, rating, comment) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $booking_id, $rating, $comment);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Thank you for your feedback!";
        header("Location: client_dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Failed to submit feedback. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        .nav h1 {
            color: #333;
            font-weight: 300;
        }
        .nav .back-link {
            color: #666;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }
        .nav .back-link:hover {
            color: #667eea;
        }
        .main-content {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .feedback-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }
        .feedback-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 500;
        }
        .booking-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 4px solid #667eea;
        }
        .booking-info h3 {
            margin-top: 0;
            color: #333;
        }
        .booking-info p {
            margin: 5px 0;
            color: #555;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-top: 15px;
            font-weight: bold;
            color: #333;
        }
        .rating {
            display: flex;
            gap: 10px;
            margin-top: 5px;
        }
        .rating input {
            display: none;
        }
        .rating label {
            font-size: 30px;
            color: #ddd;
            cursor: pointer;
        }
        .rating input:checked ~ label,
        .rating label:hover,
        .rating label:hover ~ label {
            color: #ffc107;
        }
        textarea {
            padding: 15px;
            margin-top: 5px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 16px;
            resize: vertical;
            transition: border-color 0.3s ease;
        }
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.6);
        }
        .error {
            color: #dc3545;
            text-align: center;
            margin-bottom: 15px;
            background: #f8d7da;
            padding: 10px;
            border-radius: 10px;
            border-left: 4px solid #dc3545;
        }
        .success {
            color: #155724;
            text-align: center;
            margin-bottom: 15px;
            background: #d4edda;
            padding: 10px;
            border-radius: 10px;
            border-left: 4px solid #28a745;
        }
        .already-submitted {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 20px;
        }
        @media (max-width: 768px) {
            .main-content {
                margin: 20px auto;
            }
            .feedback-card {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <h1>Submit Feedback</h1>
        <a href="client_dashboard.php" class="back-link">&larr; Back to Dashboard</a>
    </nav>

    <div class="main-content">
        <div class="feedback-card">
            <?php
            if (isset($_SESSION['error'])) {
                echo '<div class="error">' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']);
            }
            if (isset($_SESSION['success'])) {
                echo '<div class="success">' . $_SESSION['success'] . '</div>';
                unset($_SESSION['success']);
            }
            ?>
            <?php if ($booking): ?>
                <?php if ($feedback_exists): ?>
                    <p class="already-submitted">You have already submitted feedback for this booking.</p>
                <?php else: ?>
                    <div class="booking-info">
                        <h3><?php echo htmlspecialchars($booking['category_name']); ?> - <?php echo htmlspecialchars($booking['worker_name']); ?></h3>
                        <p><strong>Date & Time:</strong> <?php echo htmlspecialchars($booking['booking_date'] . ' ' . $booking['booking_time']); ?></p>
                        <p><strong>Status:</strong> <?php echo ucfirst($booking['status']); ?></p>
                    </div>

                    <form action="client_feedback.php?booking_id=<?php echo $booking_id; ?>" method="post">
                        <label for="rating">Rating:</label>
                        <div class="rating">
                            <input type="radio" id="star5" name="rating" value="5" required>
                            <label for="star5">★</label>
                            <input type="radio" id="star4" name="rating" value="4">
                            <label for="star4">★</label>
                            <input type="radio" id="star3" name="rating" value="3">
                            <label for="star3">★</label>
                            <input type="radio" id="star2" name="rating" value="2">
                            <label for="star2">★</label>
                            <input type="radio" id="star1" name="rating" value="1">
                            <label for="star1">★</label>
                        </div>

                        <label for="comment">Comments:</label>
                        <textarea name="comment" id="comment" rows="4" placeholder="Share your experience with this service..."></textarea>

                        <button type="submit" name="submit_feedback" class="btn">Submit Feedback</button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <p>Booking not found or not eligible for feedback.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
