<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header("Location: login.php?role=client");
    exit();
}
include 'db_connection.php';

// Get client's ongoing bookings (accepted or completed)
$stmt = $conn->prepare("SELECT b.id, b.booking_date, b.booking_time, b.status, b.notes, u.name as worker_name, u.phone as worker_phone, c.name as category_name
                        FROM bookings b
                        JOIN users u ON b.worker_id = u.id
                        JOIN categories c ON b.category_id = c.id
                        WHERE b.client_id = ? AND b.status IN ('accepted', 'completed')
                        ORDER BY b.booking_date DESC, b.booking_time DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$ongoing_bookings = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track My Jobs</title>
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
            max-width: 1200px;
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
        .jobs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
        }
        .job-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        .job-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }
        .job-header h3 {
            margin-bottom: 5px;
            font-weight: 300;
        }
        .job-header .category {
            font-size: 14px;
            opacity: 0.9;
        }
        .job-content {
            padding: 20px;
        }
        .job-detail {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .job-detail:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 500;
            color: #666;
        }
        .detail-value {
            color: #333;
        }
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            color: white;
            font-weight: 500;
            font-size: 12px;
            text-transform: uppercase;
            display: inline-block;
        }
        .status.accepted { background-color: #2ed573; }
        .status.completed { background-color: #3742fa; }
        .feedback-btn {
            background: linear-gradient(135deg, #ffa726 0%, #fb8c00 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            margin-top: 15px;
            width: 100%;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
        }
        .feedback-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 167, 38, 0.3);
        }
        .no-jobs {
            text-align: center;
            color: #666;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            font-style: italic;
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
            .jobs-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <h1>Track My Jobs</h1>
        <div class="user-info">Welcome, <?php echo $_SESSION['username']; ?></div>
    </nav>

    <div class="main-content">
        <a href="client_dashboard.php" class="back-link" style="color: white; text-decoration: none; font-weight: bold;"
   onmouseover="this.style.color='#cccccc';"
   onmouseout="this.style.color='white';">&larr; Back to Dashboard</a>

        <?php if ($ongoing_bookings->num_rows > 0): ?>
            <div class="jobs-grid">
                <?php while ($booking = $ongoing_bookings->fetch_assoc()): ?>
                    <div class="job-card">
                        <div class="job-header">
                            <h3><?php echo htmlspecialchars($booking['worker_name']); ?></h3>
                            <div class="category"><?php echo htmlspecialchars($booking['category_name']); ?></div>
                        </div>
                        <div class="job-content">
                            <div class="job-detail">
                                <span class="detail-label">Date & Time:</span>
                                <span class="detail-value"><?php echo htmlspecialchars($booking['booking_date'] . ' ' . $booking['booking_time']); ?></span>
                            </div>
                            <div class="job-detail">
                                <span class="detail-label">Status:</span>
                                <span class="status <?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span>
                            </div>
                            <div class="job-detail">
                                <span class="detail-label">Worker Phone:</span>
                                <span class="detail-value"><?php echo htmlspecialchars($booking['worker_phone']); ?></span>
                            </div>
                            <?php if ($booking['notes']): ?>
                                <div class="job-detail">
                                    <span class="detail-label">Notes:</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($booking['notes']); ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if ($booking['status'] == 'completed'): ?>
                                <a href="client_feedback.php?booking_id=<?php echo $booking['id']; ?>" class="feedback-btn">Leave Feedback</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-jobs">You don't have any ongoing jobs to track.</div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>
