<?php
require_once 'config.php';
session_start();

// Admin authentication
$admin_password = "admin123"; // Change this to a secure password

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    if ($_POST['password'] === $admin_password) {
        $_SESSION['is_admin'] = true;
    } else {
        $error = "Invalid password";
    }
}

// Check if admin is logged in
if (!isset($_SESSION['is_admin'])) {
    header("Location: admin_login.php");
    exit;
}

// Get selected date (default to today)
$selected_date = isset($_POST['selected_date']) ? $_POST['selected_date'] : date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #364fc7;
            --secondary-color: #4dabf7;
            --success-color: #2b8a3e;
            --danger-color: #e03131;
            --background-color: #f8f9fa;
        }

        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--background-color);
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: var(--primary-color);
            color: white;
            padding: 20px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
        }

        .sidebar-menu li {
            margin-bottom: 10px;
        }

        .sidebar-menu a {
            color: white;
            text-decoration: none;
            padding: 10px;
            display: block;
            border-radius: 5px;
        }

        .sidebar-menu a:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .main-content {
            flex-grow: 1;
            padding: 20px;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .card h3 {
            margin-top: 0;
            color: var(--primary-color);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-top: 20px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: var(--primary-color);
            color: white;
        }

        .btn {
            padding: 8px 15px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            color: white;
        }

        .btn-primary { background-color: var(--primary-color); }
        .btn-danger { background-color: var(--danger-color); }

        .date-picker {
            margin-bottom: 20px;
        }

        .status-present { color: var(--success-color); }
        .status-absent { color: var(--danger-color); }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul class="sidebar-menu">
                <li><a href="#dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="add_schedule.php"><i class="fas fa-plus"></i> Add Schedule</a></li>
                <li><a href="delete_schedule.php"><i class="fas fa-trash"></i> Delete Schedule</a></li>
                <li><a href="generate_rotation.php"><i class="fas fa-sync"></i> Generate Rotation</a></li>
                <li><a href="attendance_report.php"><i class="fas fa-clipboard-list"></i> Attendance Report</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <h1>Admin Dashboard</h1>

            <div class="date-picker">
                <form method="POST">
                    <input type="date" name="selected_date" 
                           value="<?php echo $selected_date; ?>" 
                           min="<?php echo date('Y-m-d'); ?>" 
                           onchange="this.form.submit()">
                </form>
            </div>

            <div class="dashboard-cards">
                <?php
                $conn = getDBConnection();
                
                // Get total employees
                $result = $conn->query("SELECT COUNT(*) as total FROM employees");
                $total_employees = $result->fetch_assoc()['total'];

                // Get present employees for selected date
                $stmt = $conn->prepare("SELECT COUNT(*) as present FROM schedules 
                                      WHERE schedule_date = ? AND attendance_status = 'present'");
                $stmt->bind_param("s", $selected_date);
                $stmt->execute();
                $present_employees = $stmt->get_result()->fetch_assoc()['present'];

                // Calculate absent employees
                $total_scheduled = $conn->query("SELECT COUNT(*) as total FROM schedules 
                                               WHERE schedule_date = '".$selected_date."'")->fetch_assoc()['total'];
                $absent_employees = $total_scheduled - $present_employees;
                ?>

                <div class="card">
                    <h3>Total Employees</h3>
                    <p class="number"><?php echo $total_employees; ?></p>
                </div>
                <div class="card">
                    <h3>Present Today</h3>
                    <p class="number status-present"><?php echo $present_employees; ?></p>
                </div>
                <div class="card">
                    <h3>Absent Today</h3>
                    <p class="number status-absent"><?php echo $absent_employees; ?></p>
                </div>
            </div>

            <h2>Attendance Report for <?php echo date('F d, Y', strtotime($selected_date)); ?></h2>
            <table>
                <thead>
                    <tr>
                        <th>Employee Name</th>
                        <th>Batch</th>
                        <th>Shift</th>
                        <th>Status</th>
                        <th>Entry Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT s.*, e.name as employee_name, e.batch_number, 
                            sh.shift_name, s.attendance_status, s.attendance_time
                            FROM schedules s
                            JOIN employees e ON s.employee_id = e.id
                            JOIN shifts sh ON s.shift_id = sh.id
                            WHERE s.schedule_date = ?
                            ORDER BY sh.start_time, e.name";
                    
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("s", $selected_date);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    while ($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['employee_name']); ?></td>
                        <td>Batch <?php echo $row['batch_number']; ?></td>
                        <td><?php echo htmlspecialchars($row['shift_name']); ?></td>
                        <td class="status-<?php echo $row['attendance_status']; ?>">
                            <?php echo ucfirst($row['attendance_status']); ?>
                        </td>
                        <td>
                            <?php echo $row['attendance_time'] ? date('h:i A', strtotime($row['attendance_time'])) : '-'; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>