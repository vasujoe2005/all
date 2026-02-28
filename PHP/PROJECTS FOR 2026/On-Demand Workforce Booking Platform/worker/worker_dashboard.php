<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'worker') {
    header("Location: login.php?role=worker");
    exit();
}
include 'db_connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worker Dashboard</title>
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
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }
        nav {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 15px 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            max-width: 1200px;
        }
        nav h1 {
            color: white;
            font-weight: 300;
            font-size: 1.5rem;
        }
        nav .user-info {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }
        .dashboard-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 1200px;
            width: 100%;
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
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        .dashboard-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
            position: relative;
            overflow: hidden;
        }
        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .dashboard-card h3 {
            color: #333;
            margin-bottom: 15px;
            font-weight: 500;
            font-size: 1.3rem;
        }
        .dashboard-card p {
            color: #666;
            margin-bottom: 25px;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 500;
            transition: transform 0.2s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        .logout-section {
            text-align: center;
            margin-top: 30px;
        }
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            .dashboard-container {
                margin: 20px;
                padding: 30px 20px;
            }
            .dashboard-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    <nav>
        <h1>Worker Dashboard</h1>
        <div class="user-info">Welcome, <?php echo $_SESSION['username']; ?>!</div>
    </nav>
    <div class="dashboard-container">
        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h3>Update Profile</h3>
                <p>Manage your profile and availability</p>
                <a href="worker_profile.php" class="btn">Update Profile</a>
            </div>
            <div class="dashboard-card">
                <h3>Incoming Bookings</h3>
                <p>View and respond to service requests</p>
                <a href="worker_bookings.php" class="btn">View Bookings</a>
            </div>
            <div class="dashboard-card">
                <h3>My Jobs</h3>
                <p>Track your accepted and completed jobs</p>
                <a href="worker_jobs.php" class="btn">My Jobs</a>
            </div>
            <div class="dashboard-card">
                <h3>Earnings</h3>
                <p>View your earnings and payment history</p>
                <a href="worker_earnings.php" class="btn">View Earnings</a>
            </div>
        </div>
        <div class="logout-section">
            <a href="logout.php" class="btn">Logout</a>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
