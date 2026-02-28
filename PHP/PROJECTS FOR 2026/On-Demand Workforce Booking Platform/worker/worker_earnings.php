<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'worker') {
    header("Location: login.php?role=worker");
    exit();
}
include 'db_connection.php';

$user_id = $_SESSION['user_id'];

// Get completed jobs with earnings (assuming a fixed rate for simplicity)
$stmt = $conn->prepare("SELECT b.id, b.booking_date, b.booking_time, b.status, b.created_at, u.name as client_name, c.name as category_name,
                        CASE 
                            WHEN c.name IN ('Electrician', 'Plumber', 'Mechanic 2 Wheeler', 'Mechanic 4 Wheeler') THEN 500
                            WHEN c.name IN ('Carpenter', 'Housekeeper', 'Gardener', 'Interior Designer') THEN 300
                            ELSE 200
                        END as earnings
                        FROM bookings b
                        JOIN users u ON b.client_id = u.id
                        JOIN categories c ON b.category_id = c.id
                        WHERE b.worker_id = ? AND b.status = 'completed'
                        ORDER BY b.booking_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$completed_jobs = $stmt->get_result();

// Calculate total earnings
$total_earnings = 0;
$jobs = [];
while ($job = $completed_jobs->fetch_assoc()) {
    $total_earnings += $job['earnings'];
    $jobs[] = $job;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Earnings</title>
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
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .earnings-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }
        .earnings-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        .earnings-summary {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 40px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        }
        .earnings-summary h3 {
            margin-top: 0;
            font-weight: 300;
            font-size: 1.2rem;
        }
        .total-earnings {
            font-size: 48px;
            font-weight: bold;
            margin: 15px 0;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .summary-text {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        .earnings-history h3 {
            color: #333;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .job-item {
            background: #f8f9fa;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            border-left: 4px solid #28a745;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .job-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .job-item p {
            margin: 8px 0;
            color: #555;
            line-height: 1.5;
        }
        .earnings {
            font-weight: bold;
            color: #28a745;
            font-size: 1.1rem;
        }
        .no-earnings {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 40px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px dashed #dee2e6;
        }
        @media (max-width: 768px) {
            .main-content {
                margin: 20px auto;
            }
            .earnings-container {
                padding: 30px 20px;
            }
            .earnings-summary {
                padding: 25px;
            }
            .total-earnings {
                font-size: 36px;
            }
            .job-item {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <h1>My Earnings</h1>
        <a href="worker_dashboard.php" class="back-link">&larr; Back to Dashboard</a>
    </nav>

    <div class="main-content">
        <div class="earnings-container">
            <div class="earnings-summary">
                <h3>Total Earnings</h3>
                <div class="total-earnings">₹<?php echo number_format($total_earnings, 2); ?></div>
                <p class="summary-text">From <?php echo count($jobs); ?> completed jobs</p>
            </div>

            <div class="earnings-history">
                <h3>Earnings History</h3>
                <?php if (count($jobs) > 0): ?>
                    <?php foreach ($jobs as $job): ?>
                        <div class="job-item">
                            <p><strong><?php echo htmlspecialchars($job['category_name']); ?> - <?php echo htmlspecialchars($job['client_name']); ?></strong></p>
                            <p><strong>Date:</strong> <?php echo htmlspecialchars($job['booking_date']); ?></p>
                            <p><strong>Earnings:</strong> <span class="earnings">₹<?php echo number_format($job['earnings'], 2); ?></span></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-earnings">No earnings yet. Complete some jobs to start earning!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
