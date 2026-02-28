<?php
require_once 'config.php';

function generateRotationSchedule($startDate) {
    $conn = getDBConnection();
    
    // Get all employees grouped by batch
    $employees = [];
    for ($batch = 1; $batch <= 3; $batch++) {
        $sql = "SELECT * FROM employees WHERE batch_number = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $batch);
        $stmt->execute();
        $result = $stmt->get_result();
        $employees[$batch] = $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get shifts
    $shifts = [];
    $sql = "SELECT * FROM shifts ORDER BY start_time";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        $shifts[] = $row;
    }

    // Calculate rotation for 3 weeks
    for ($week = 0; $week < 3; $week++) {
        // Calculate batch-shift mapping for this week
        $batchShiftMapping = [
            1 => ($week % 3), // Batch 1's shift index
            2 => (($week + 1) % 3), // Batch 2's shift index
            3 => (($week + 2) % 3)  // Batch 3's shift index
        ];

        // Generate schedules for each day of the week
        for ($day = 0; $day < 7; $day++) {
            $currentDate = date('Y-m-d', strtotime($startDate . " +{$week} weeks +{$day} days"));
            
            // Assign each batch to their respective shift
            foreach ($batchShiftMapping as $batch => $shiftIndex) {
                $shift = $shifts[$shiftIndex];
                
                // Assign all employees in the batch to this shift
                foreach ($employees[$batch] as $employee) {
                    $sql = "INSERT INTO schedules (employee_id, shift_id, schedule_date) 
                           VALUES (?, ?, ?)";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("iis", $employee['id'], $shift['id'], $currentDate);
                    $stmt->execute();
                }
            }
        }
    }

    $conn->close();
}

// Admin interface to generate rotation schedule
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['generate_schedule'])) {
        $startDate = $_POST['start_date'];
        
        // Clear existing schedules first
        $conn = getDBConnection();
        $sql = "DELETE FROM schedules WHERE schedule_date >= ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $startDate);
        $stmt->execute();
        $conn->close();

        // Generate new rotation schedule
        generateRotationSchedule($startDate);
        $success = "Rotation schedule generated successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Rotation Schedule</title>
    <style>
        /* Reuse styles from delete_schedule.php */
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
            width: 100%;
        }

        .success {
            color: #2b8a3e;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Generate Rotation Schedule</h1>

        <?php if (isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="start_date">Start Date:</label>
                <input type="date" name="start_date" id="start_date" required>
            </div>
            <button type="submit" name="generate_schedule">Generate Schedule</button>
        </form>

        <div style="margin-top: 20px;">
            <h3>Rotation Pattern:</h3>
            <p>Week 1:</p>
            <ul>
                <li>Batch 1 → Morning Shift</li>
                <li>Batch 2 → Evening Shift</li>
                <li>Batch 3 → Night Shift</li>
            </ul>
            <p>Week 2:</p>
            <ul>
                <li>Batch 1 → Evening Shift</li>
                <li>Batch 2 → Night Shift</li>
                <li>Batch 3 → Morning Shift</li>
            </ul>
            <p>Week 3:</p>
            <ul>
                <li>Batch 1 → Night Shift</li>
                <li>Batch 2 → Morning Shift</li>
                <li>Batch 3 → Evening Shift</li>
            </ul>
        </div>
        <a href="admin_panel.php" class="back-link">Back to Dashboard</a>

    </div>
</body>
</html>