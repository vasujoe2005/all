<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php?role=admin");
    exit();
}
include 'db_connection.php';

// Get statistics
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role != 'admin'")->fetch_assoc()['count'];
$total_workers = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'worker'")->fetch_assoc()['count'];
$total_clients = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'client'")->fetch_assoc()['count'];
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
$completed_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'completed'")->fetch_assoc()['count'];
$pending_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'")->fetch_assoc()['count'];

// Get recent bookings
$recent_bookings = $conn->query("SELECT b.booking_date, b.status, u_client.name as client_name, u_worker.name as worker_name, c.name as category_name
                                FROM bookings b
                                JOIN users u_client ON b.client_id = u_client.id
                                JOIN users u_worker ON b.worker_id = u_worker.id
                                JOIN categories c ON b.category_id = c.id
                                ORDER BY b.created_at DESC LIMIT 10");

// Get popular categories
$popular_categories = $conn->query("SELECT c.name, COUNT(b.id) as booking_count
                                   FROM categories c
                                   LEFT JOIN bookings b ON c.id = b.category_id
                                   GROUP BY c.id, c.name
                                   ORDER BY booking_count DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics</title>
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
        .nav .welcome {
            color: #666;
            font-size: 14px;
        }
        .main-content {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .dashboard-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }
        .dashboard-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .back-link:hover {
            color: #764ba2;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-left: 4px solid #667eea;
        }
        .stat-card h3 {
            margin-top: 0;
            color: #333;
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .stat-card p {
            color: #666;
            margin: 0;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.5px;
        }
        .reports-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 30px;
        }
        .report-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .report-card h3 {
            margin-top: 0;
            color: #333;
            font-weight: 500;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .report-table th, .report-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        .report-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        .report-table tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
        }
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            color: white;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status.pending { background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%); }
        .status.accepted { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); }
        .status.completed { background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); }
        .status.cancelled { background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%); }
        @media (max-width: 768px) {
            .main-content {
                margin: 20px auto;
            }
            .dashboard-container {
                padding: 30px 20px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .stat-card {
                padding: 20px;
            }
            .stat-card h3 {
                font-size: 36px;
            }
            .reports-section {
                grid-template-columns: 1fr;
            }
            .report-card {
                padding: 20px;
            }
            .report-table {
                font-size: 14px;
            }
            .report-table th, .report-table td {
                padding: 10px;
            }
            .nav {
                flex-direction: column;
                text-align: center;
            }
            .nav .welcome {
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="nav">
        <h1>Reports & Analytics</h1>
        <div class="welcome">Admin Panel</div>
    </div>
    <div class="main-content">
        <div class="dashboard-container">
            <a href="admin_dashboard.php" class="back-link">&larr; Back to Dashboard</a>

        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $total_users; ?></h3>
                <p>Total Users</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_workers; ?></h3>
                <p>Total Workers</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_clients; ?></h3>
                <p>Total Clients</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_bookings; ?></h3>
                <p>Total Bookings</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $completed_bookings; ?></h3>
                <p>Completed Bookings</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $pending_bookings; ?></h3>
                <p>Pending Bookings</p>
            </div>
        </div>

        <div class="reports-section">
            <div class="report-card">
                <h3>Recent Bookings</h3>
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Worker</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($booking = $recent_bookings->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($booking['client_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['worker_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['category_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['booking_date']); ?></td>
                                <td><span class="status <?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="report-card">
                <h3>Popular Categories</h3>
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Bookings</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($category = $popular_categories->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($category['name']); ?></td>
                                <td><?php echo $category['booking_count']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
