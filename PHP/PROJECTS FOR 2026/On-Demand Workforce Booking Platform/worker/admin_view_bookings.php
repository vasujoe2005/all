<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php?role=admin");
    exit();
}
include 'db_connection.php';

// Handle booking status updates
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    $new_status = $_POST['new_status'];
    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $booking_id);
    $stmt->execute();
    $_SESSION['success'] = "Booking status updated successfully.";
    header("Location: admin_view_bookings.php");
    exit();
}

// Get all bookings with details
$bookings = $conn->query("SELECT b.id, b.booking_date, b.booking_time, b.status, b.notes, b.created_at,
                         u_client.name as client_name, u_worker.name as worker_name, c.name as category_name
                         FROM bookings b
                         JOIN users u_client ON b.client_id = u_client.id
                         JOIN users u_worker ON b.worker_id = u_worker.id
                         JOIN categories c ON b.category_id = c.id
                         ORDER BY b.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View All Bookings</title>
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
        .booking-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .booking-table th, .booking-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        .booking-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        .booking-table tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
        }
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            color: white;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status.pending { background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%); }
        .status.accepted { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); }
        .status.completed { background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); }
        .status.cancelled { background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%); }
        .btn {
            background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.5);
        }
        .success {
            color: #28a745;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 500;
            background: rgba(40, 167, 69, 0.1);
            padding: 10px;
            border-radius: 10px;
            border-left: 4px solid #28a745;
        }
        .no-bookings {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 40px;
            background: rgba(255,255,255,0.5);
            border-radius: 10px;
        }
        @media (max-width: 768px) {
            .main-content {
                margin: 20px auto;
            }
            .dashboard-container {
                padding: 30px 20px;
            }
            .booking-table {
                font-size: 14px;
            }
            .booking-table th, .booking-table td {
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
        <h1>All Bookings</h1>
        <div class="welcome">Admin Panel</div>
    </div>
    <div class="main-content">
        <div class="dashboard-container">
            <a href="admin_dashboard.php" class="back-link">&larr; Back to Dashboard</a>
        
        <?php
        if (isset($_SESSION['success'])) {
            echo '<div class="success">' . $_SESSION['success'] . '</div>';
            unset($_SESSION['success']);
        }
        ?>

        <?php if ($bookings->num_rows > 0): ?>
            <table class="booking-table">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Client</th>
                        <th>Worker</th>
                        <th>Service</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                        <th>Booked On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($booking = $bookings->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $booking['id']; ?></td>
                            <td><?php echo htmlspecialchars($booking['client_name']); ?></td>
                            <td><?php echo htmlspecialchars($booking['worker_name']); ?></td>
                            <td><?php echo htmlspecialchars($booking['category_name']); ?></td>
                            <td><?php echo htmlspecialchars($booking['booking_date'] . ' ' . $booking['booking_time']); ?></td>
                            <td><span class="status <?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span></td>
                            <td><?php echo htmlspecialchars(date('M d, Y H:i', strtotime($booking['created_at']))); ?></td>
                            <td>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                    <select name="new_status" style="padding: 4px; margin-right: 5px;">
                                        <option value="pending" <?php echo ($booking['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                        <option value="accepted" <?php echo ($booking['status'] == 'accepted') ? 'selected' : ''; ?>>Accepted</option>
                                        <option value="completed" <?php echo ($booking['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                                        <option value="cancelled" <?php echo ($booking['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-bookings">No bookings found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>
