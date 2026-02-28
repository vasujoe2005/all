<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header("Location: login.php?role=client");
    exit();
}
include 'db_connection.php';

$worker_id = $_GET['worker_id'] ?? null;
$worker = null;
$categories = [];

if ($worker_id) {
    // Get worker details
    $stmt = $conn->prepare("SELECT u.name, u.phone, u.email, c.name as category_name, wp.skills, wp.experience, wp.rating, wp.availability
                            FROM users u
                            JOIN worker_profiles wp ON u.id = wp.worker_id
                            JOIN categories c ON wp.category_id = c.id
                            WHERE u.id = ? AND u.role = 'worker'");
    $stmt->bind_param("i", $worker_id);
    $stmt->execute();
    $worker = $stmt->get_result()->fetch_assoc();

    // Get all categories for booking
    $categories_result = $conn->query("SELECT * FROM categories ORDER BY name");
    while ($cat = $categories_result->fetch_assoc()) {
        $categories[] = $cat;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $client_id = $_SESSION['user_id'];
    $worker_id = $_POST['worker_id'];
    $category_id = $_POST['category_id'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $notes = $_POST['notes'];

    // Check for double booking
    $stmt = $conn->prepare("SELECT id FROM bookings WHERE worker_id = ? AND booking_date = ? AND booking_time = ? AND status IN ('pending', 'accepted')");
    $stmt->bind_param("iss", $worker_id, $booking_date, $booking_time);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $_SESSION['error'] = "This time slot is already booked. Please choose a different time.";
        header("Location: client_book.php?worker_id=$worker_id");
        exit();
    }

    // Insert booking
    $stmt = $conn->prepare("INSERT INTO bookings (client_id, worker_id, category_id, booking_date, booking_time, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiisss", $client_id, $worker_id, $category_id, $booking_date, $booking_time, $notes);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Booking request sent successfully!";
        header("Location: client_dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Booking failed. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Service</title>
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
        .nav .user-info {
            color: #666;
            font-size: 14px;
        }
        .main-content {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .back-link:hover {
            color: #764ba2;
            transform: translateX(-5px);
        }
        .booking-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .worker-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .worker-header h2 {
            margin-bottom: 10px;
            font-weight: 300;
        }
        .worker-details {
            padding: 30px;
            background: #f8f9ff;
        }
        .worker-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .info-item {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .info-item strong {
            color: #667eea;
            display: block;
            margin-bottom: 5px;
        }
        .rating {
            color: #ffa726;
            font-size: 18px;
        }
        .booking-form {
            background: white;
            padding: 30px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        label {
            font-weight: 500;
            color: #333;
            margin-bottom: 8px;
        }
        select, input[type="date"], input[type="time"], textarea {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        select:focus, input:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 20px;
        }
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        .error {
            background: linear-gradient(135deg, #ff4757 0%, #ff3838 100%);
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .success {
            background: linear-gradient(135deg, #2ed573 0%, #1e90ff 100%);
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .worker-not-found {
            text-align: center;
            color: #666;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        @media (max-width: 768px) {
            .nav {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            .main-content {
                margin: 20px auto;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .worker-info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <h1>Book Service</h1>
        <div class="user-info">Welcome, <?php echo $_SESSION['username']; ?></div>
    </nav>

    <div class="main-content">
        <a href="client_search.php" class="back-link">&larr; Back to Search</a>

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

        <?php if ($worker): ?>
            <div class="booking-container">
                <div class="worker-header">
                    <h2><?php echo htmlspecialchars($worker['name']); ?></h2>
                    <p>Book your service with this professional</p>
                </div>

                <div class="worker-details">
                    <div class="worker-info-grid">
                        <div class="info-item">
                            <strong>Category</strong>
                            <?php echo htmlspecialchars($worker['category_name']); ?>
                        </div>
                        <div class="info-item">
                            <strong>Skills</strong>
                            <?php echo htmlspecialchars($worker['skills']); ?>
                        </div>
                        <div class="info-item">
                            <strong>Experience</strong>
                            <?php echo htmlspecialchars($worker['experience']); ?> years
                        </div>
                        <div class="info-item">
                            <strong>Rating</strong>
                            <span class="rating"><?php echo str_repeat('★', round($worker['rating'])) . str_repeat('☆', 5 - round($worker['rating'])); ?></span> (<?php echo $worker['rating']; ?>)
                        </div>
                        <div class="info-item">
                            <strong>Phone</strong>
                            <?php echo htmlspecialchars($worker['phone']); ?>
                        </div>
                        <div class="info-item">
                            <strong>Availability</strong>
                            <?php echo htmlspecialchars($worker['availability']); ?>
                        </div>
                    </div>
                </div>

                <form class="booking-form" action="client_book.php?worker_id=<?php echo $worker_id; ?>" method="post">
                    <input type="hidden" name="worker_id" value="<?php echo $worker_id; ?>">

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="category_id">Service Category:</label>
                            <select name="category_id" id="category_id" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" <?php echo ($worker['category_name'] == $category['name']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="booking_date">Preferred Date:</label>
                            <input type="date" name="booking_date" id="booking_date" required min="<?php echo date('Y-m-d'); ?>">
                        </div>

                        <div class="form-group">
                            <label for="booking_time">Preferred Time:</label>
                            <input type="time" name="booking_time" id="booking_time" required>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label for="notes">Additional Notes:</label>
                        <textarea name="notes" id="notes" placeholder="Describe your service requirements..."></textarea>
                    </div>

                    <button type="submit" class="submit-btn">Send Booking Request</button>
                </form>
            </div>
        <?php else: ?>
            <div class="worker-not-found">Worker not found.</div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>
