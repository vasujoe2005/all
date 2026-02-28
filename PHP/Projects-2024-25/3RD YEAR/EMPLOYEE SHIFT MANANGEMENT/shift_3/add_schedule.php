<?php
require_once 'config.php';
session_start();

// Check if user is admin (you should implement proper authentication)
$admin_password = "admin123"; // Change this to a secure password

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['admin_login'])) {
        if ($_POST['password'] === $admin_password) {
            $_SESSION['is_admin'] = true;
        } else {
            $error = "Invalid password";
        }
    } elseif (isset($_POST['add_schedule']) && isset($_SESSION['is_admin'])) {
        $employee_id = $_POST['employee_id'];
        $shift_id = $_POST['shift_id'];
        $date = $_POST['date'];
        
        if (addSchedule($employee_id, $shift_id, $date)) {
            $success = "Schedule added successfully";
        } else {
            $error = "Failed to add schedule";
        }
    }
}

// Get employees and shifts if admin is logged in
if (isset($_SESSION['is_admin'])) {
    $employees = getEmployees();
    $shifts = getShifts();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Schedule - Admin</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f6fa;
        }

        .container {
            max-width: 600px;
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

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input, select {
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
            width: 100%;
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
    </style>
</head>
<body>
    <div class="container">
        <h1>Add Schedule - Admin</h1>
        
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
            <!-- Add Schedule Form -->
            <form method="POST">
                <div class="form-group">
                    <label for="employee_id">Employee:</label>
                    <select name="employee_id" id="employee_id" required>
                        <option value="">Select Employee</option>
                        <?php foreach ($employees as $employee): ?>
                            <option value="<?php echo $employee['id']; ?>">
                                <?php echo htmlspecialchars($employee['name']); ?> 
                                (Batch <?php echo $employee['batch_number']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="shift_id">Shift:</label>
                    <select name="shift_id" id="shift_id" required>
                        <option value="">Select Shift</option>
                        <?php foreach ($shifts as $shift): ?>
                            <option value="<?php echo $shift['id']; ?>">
                                <?php echo htmlspecialchars($shift['shift_name']); ?> 
                                (<?php echo date('h:i A', strtotime($shift['start_time'])); ?> - 
                                <?php echo date('h:i A', strtotime($shift['end_time'])); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="date">Date:</label>
                    <input type="date" name="date" id="date" required>
                </div>

                <button type="submit" name="add_schedule">Add Schedule</button>
            </form>
        <?php endif; ?>

        <a href="admin_panel.php" class="back-link">Back to Dashboard</a>
    </div>
</body>
</html>