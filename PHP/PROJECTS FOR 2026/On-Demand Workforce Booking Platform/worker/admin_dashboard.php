<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php?role=admin");
    exit();
}
include 'db_connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
            max-width: 1200px;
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
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        .dashboard-item {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid #dee2e6;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .dashboard-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        .dashboard-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .dashboard-item h3 {
            margin-top: 0;
            color: #333;
            font-weight: 500;
            margin-bottom: 15px;
        }
        .dashboard-item p {
            color: #666;
            line-height: 1.5;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        .logout {
            text-align: center;
            margin-top: 30px;
        }
        .logout .btn {
            background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
        }
        .logout .btn:hover {
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.6);
        }
        @media (max-width: 768px) {
            .main-content {
                margin: 20px auto;
            }
            .dashboard-container {
                padding: 30px 20px;
            }
            .dashboard-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .dashboard-item {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <h1>Admin Dashboard</h1>
        <div class="welcome">Welcome, <?php echo $_SESSION['username']; ?>!</div>
    </nav>

    <div class="main-content">
        <div class="dashboard-container">
            <div class="dashboard-grid">
                <div class="dashboard-item">
                    <h3>Manage Users</h3>
                    <p>Add, remove, or modify user and worker details</p>
                    <a href="admin_manage_users.php" class="btn">Manage Users</a>
                </div>
                <div class="dashboard-item">
                    <h3>Manage Categories</h3>
                    <p>Approve or disable service categories</p>
                    <a href="admin_manage_categories.php" class="btn">Manage Categories</a>
                </div>
                <div class="dashboard-item">
                    <h3>View Bookings</h3>
                    <p>Monitor platform activity and bookings</p>
                    <a href="admin_view_bookings.php" class="btn">View Bookings</a>
                </div>
                <div class="dashboard-item">
                    <h3>Reports</h3>
                    <p>View performance reports and analytics</p>
                    <a href="admin_view_reports.php" class="btn">View Reports</a>
                </div>
            </div>
            <div class="logout">
                <a href="logout.php" class="btn">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
