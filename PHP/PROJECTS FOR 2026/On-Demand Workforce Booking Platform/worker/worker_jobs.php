<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'worker') {
    header("Location: login.php?role=worker");
    exit();
}
include 'db_connection.php';

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['complete_job'])) {
    $booking_id = $_POST['booking_id'];
    $stmt = $conn->prepare("UPDATE bookings SET status = 'completed' WHERE id = ? AND worker_id = ? AND status = 'accepted'");
    $stmt->bind_param("ii", $booking_id, $user_id);
    $stmt->execute();
    header("Location: worker_jobs.php");
    exit();
}

// Get accepted and completed jobs
$stmt = $conn->prepare("SELECT b.id, b.booking_date, b.booking_time, b.status, b.notes, b.created_at, u.name as client_name, u.phone as client_phone, c.name as category_name
                        FROM bookings b
                        JOIN users u ON b.client_id = u.id
                        JOIN categories c ON b.category_id = c.id
                        WHERE b.worker_id = ? AND b.status IN ('accepted', 'completed')
                        ORDER BY b.booking_date DESC, b.booking_time DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$jobs = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Jobs</title>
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
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .jobs-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }
        .jobs-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        .job-item {
            background: #f8f9fa;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 10px;
            border-left: 4px solid #667eea;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .job-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .job-item h3 {
            margin-top: 0;
            color: #333;
            font-weight: 500;
        }
        .job-item p {
            margin: 8px 0;
            color: #555;
            line-height: 1.5;
        }
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            color: white;
            font-weight: 500;
            display: inline-block;
            font-size: 12px;
        }
        .status.accepted { background-color: #66bb6a; }
        .status.completed { background-color: #26a69a; }
        .btn {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            margin-top: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(23, 162, 184, 0.4);
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(23, 162, 184, 0.6);
        }
        .no-jobs {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 40px;
        }
        @media (max-width: 768px) {
            .main-content {
                margin: 20px auto;
            }
            .jobs-container {
                padding: 30px 20px;
            }
            .job-item {
                padding: 20px;
            }
            .btn {
                padding: 8px 16px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <h1>My Jobs</h1>
        <a href="worker_dashboard.php" class="back-link">&larr; Back to Dashboard</a>
    </nav>

    <div class="main-content">
        <div class="jobs-container">
            <?php if ($jobs->num_rows > 0): ?>
                <?php while ($job = $jobs->fetch_assoc()): ?>
                    <div class="job-item">
                        <h3><?php echo htmlspecialchars($job['category_name']); ?> - <?php echo htmlspecialchars($job['client_name']); ?></h3>
                        <p><strong>Date & Time:</strong> <?php echo htmlspecialchars($job['booking_date'] . ' ' . $job['booking_time']); ?></p>
                        <p><strong>Status:</strong> <span class="status <?php echo $job['status']; ?>"><?php echo ucfirst($job['status']); ?></span></p>
                        <p><strong>Client Phone:</strong> <?php echo htmlspecialchars($job['client_phone']); ?></p>
                        <p><strong>Booked on:</strong> <?php echo htmlspecialchars(date('M d, Y H:i', strtotime($job['created_at']))); ?></p>
                        <?php if ($job['notes']): ?>
                            <p><strong>Notes:</strong> <?php echo htmlspecialchars($job['notes']); ?></p>
                        <?php endif; ?>
                        <?php if ($job['status'] == 'accepted'): ?>
                            <form method="post" style="display: inline;">
                                <input type="hidden" name="booking_id" value="<?php echo $job['id']; ?>">
                                <button type="submit" name="complete_job" class="btn">Mark as Completed</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="no-jobs">You don't have any jobs yet.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
