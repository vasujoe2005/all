<?php
require_once 'config.php';
session_start();

// Check if user is admin
$admin_password = "admin123"; // Change this to a secure password

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['admin_login'])) {
        if ($_POST['password'] === $admin_password) {
            $_SESSION['is_admin'] = true;
        } else {
            $error = "Invalid password";
        }
    } elseif (isset($_POST['delete_schedule']) && isset($_SESSION['is_admin'])) {
        $schedule_id = $_POST['schedule_id'];
        $conn = getDBConnection();
        
        $sql = "DELETE FROM schedules WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $schedule_id);
        
        if ($stmt->execute()) {
            $success = "Schedule deleted successfully";
        } else {
            $error = "Failed to delete schedule";
        }
        $conn->close();
    }
}

// Get schedules if admin is logged in
$schedules = [];
$selected_date = date('Y-m-d'); // Default to today

if (isset($_SESSION['is_admin'])) {
    if (isset($_POST['filter_date'])) {
        $selected_date = $_POST['filter_date'];
    }

    $conn = getDBConnection();
    $sql = "SELECT s.id, e.name as employee_name, e.batch_number, 
            sh.shift_name, s.schedule_date 
            FROM schedules s 
            JOIN employees e ON s.employee_id = e.id 
            JOIN shifts sh ON s.shift_id = sh.id 
            WHERE s.schedule_date = ?
            ORDER BY sh.shift_name";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $selected_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $schedules = $result->fetch_all(MYSQLI_ASSOC);
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Schedule - Admin</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f6fa;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }

        h1 {
            color: #364fc7;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            background-color: #364fc7;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        button.delete {
            background-color: #e03131;
        }

        button:hover {
            opacity: 0.9;
        }

        .error {
            color: #e03131;
            margin-bottom: 15px;
        }

        .success {
            color: #2b8a3e;
            margin-bottom: 15px;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #364fc7;
            text-decoration: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #364fc7;
            color: white;
        }

        tr:hover {
            background-color: #f5f6fa;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Delete Schedule - Admin</h1>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (!isset($_SESSION['is_admin'])): ?>
            <!-- Admin Login Form -->
            <form method="POST">
                <div class="form-group">
                    <label for="password">Admin Password:</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <button type="submit" name="admin_login">Login</button>
            </form>
        <?php else: ?>
            <!-- Date Filter Form -->
            <form method="POST" style="margin-bottom: 20px;">
                <div class="form-group">
                    <label for="filter_date">Select Date:</label>
                    <input type="date" name="filter_date" id="filter_date" value="<?php echo $selected_date; ?>" required>
                </div>
                <button type="submit">Filter</button>
            </form>

            <!-- Schedule List -->
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Employee</th>
                        <th>Batch</th>
                        <th>Shift</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($schedules)): ?>
                        <tr>
                            <td colspan="5">No schedules found for this date.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($schedules as $schedule): ?>
                            <tr>
                                <td><?php echo date('Y-m-d', strtotime($schedule['schedule_date'])); ?></td>
                                <td><?php echo htmlspecialchars($schedule['employee_name']); ?></td>
                                <td>Batch <?php echo $schedule['batch_number']; ?></td>
                                <td><?php echo htmlspecialchars($schedule['shift_name']); ?></td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="schedule_id" value="<?php echo $schedule['id']; ?>">
                                        <button type="submit" name="delete_schedule" class="delete" 
                                                onclick="return confirm('Are you sure you want to delete this schedule?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <a href="admin_panel.php" class="back-link">Back to Dashboard</a>
    </div>
</body>
</html>