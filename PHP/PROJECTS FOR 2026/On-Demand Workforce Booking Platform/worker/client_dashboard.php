<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header("Location: login.php?role=client");
    exit();
}
include 'db_connection.php';

// Get client's stats
$user_id = $_SESSION['user_id'];
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE client_id = $user_id")->fetch_assoc()['count'];
$active_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE client_id = $user_id AND status IN ('pending', 'accepted')")->fetch_assoc()['count'];
$completed_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE client_id = $user_id AND status = 'completed'")->fetch_assoc()['count'];

// Get client's recent bookings
$stmt = $conn->prepare("SELECT b.id, b.booking_date, b.booking_time, b.status, b.notes, u.name as worker_name, c.name as category_name
                        FROM bookings b
                        JOIN users u ON b.worker_id = u.id
                        JOIN categories c ON b.category_id = c.id
                        WHERE b.client_id = ?
                        ORDER BY b.created_at DESC LIMIT 3");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$recent_bookings = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard</title>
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
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card h3 {
            color: #333;
            font-size: 2rem;
            font-weight: 300;
            margin-bottom: 5px;
        }
        .stat-card p {
            color: #666;
            font-size: 0.9rem;
        }
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        .action-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .action-card h3 {
            color: #333;
            margin-bottom: 15px;
            font-weight: 500;
        }
        .action-card p {
            color: #666;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .recent-bookings {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .recent-bookings h3 {
            color: #333;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .booking-item {
            background: #f8f9fa;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }
        .booking-item p {
            margin: 5px 0;
            color: #555;
        }
        .status {
            padding: 4px 12px;
            border-radius: 20px;
            color: white;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }
        .status.pending { background-color: #ffa726; }
        .status.accepted { background-color: #66bb6a; }
        .status.completed { background-color: #26a69a; }
        .status.cancelled { background-color: #ef5350; }
        .no-bookings {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 20px;
        }
        .logout-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #ff4757;
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            box-shadow: 0 5px 15px rgba(255, 71, 87, 0.3);
            transition: all 0.3s ease;
        }
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 71, 87, 0.4);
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
            .stats-grid, .actions-grid {
                grid-template-columns: 1fr;
            }
            .logout-btn {
                position: static;
                margin: 20px auto;
                display: block;
                text-align: center;
                width: fit-content;
            }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <h1>Client Dashboard</h1>
        <div class="user-info">Welcome, <?php echo $_SESSION['username']; ?></div>
    </nav>

    <div class="main-content">
        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $total_bookings; ?></h3>
                <p>Total Bookings</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $active_bookings; ?></h3>
                <p>Active Jobs</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $completed_bookings; ?></h3>
                <p>Completed</p>
            </div>
        </div>

        <div class="actions-grid">
            <div class="action-card">
                <h3>Search Workers</h3>
                <p>Find and browse available workers by category and location.</p>
                <a href="client_search.php" class="btn">Search Workers</a>
            </div>
            <div class="action-card">
                <h3>My Bookings</h3>
                <p>View and manage all your service bookings and history.</p>
                <a href="client_bookings.php" class="btn">View Bookings</a>
            </div>
            <div class="action-card">
                <h3>Give Feedback</h3>
                <p>Rate and review completed services to help others.</p>
                <a href="client_track.php" class="btn">Give Feedback</a>
            </div>
            
        </div>

        <div class="recent-bookings">
            <h3>Recent Activity</h3>
            <?php if ($recent_bookings->num_rows > 0): ?>
                <?php while ($booking = $recent_bookings->fetch_assoc()): ?>
                    <div class="booking-item">
                        <p><strong><?php echo htmlspecialchars($booking['worker_name']); ?></strong> - <?php echo htmlspecialchars($booking['category_name']); ?></p>
                        <p><?php echo htmlspecialchars($booking['booking_date'] . ' at ' . $booking['booking_time']); ?> <span class="status <?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span></p>
                        <?php if ($booking['notes']): ?>
                            <p><em><?php echo htmlspecialchars($booking['notes']); ?></em></p>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-bookings">No recent bookings found. Start by searching for workers!</div>
            <?php endif; ?>
        </div>
    </div>

    <a href="logout.php" class="logout-btn">Logout</a>
</body>
</html>
<?php $conn->close(); ?>
