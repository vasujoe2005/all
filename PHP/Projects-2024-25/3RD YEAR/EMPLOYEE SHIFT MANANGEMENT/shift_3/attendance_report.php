<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['is_admin'])) {
    header("Location: admin_login.php");
    exit;
}

$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Prevent selecting past dates
$min_date = date('Y-m-d');
if ($selected_date < $min_date) {
    $selected_date = $min_date;
}

$conn = getDBConnection();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Report</title>
    <style>
        /* Reuse styles from admin_panel.php */
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f6fa;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }

        h1 {
            color: #364fc7;
            margin-bottom: 20px;
        }

        .filters {
            margin-bottom: 20px;
            display: flex;
            gap: 20px;
            align-items: center;
        }

        select, input {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .status-present { color: #2b8a3e; }
        .status-absent { color: #e03131; }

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

        .export-btn {
            background-color: #364fc7;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .summary-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }

        .summary-card h3 {
            margin: 0;
            color: #364fc7;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Attendance Report</h1>

        <div class="filters">
            <form method="GET">
                <input type="date" name="date" 
                       value="<?php echo $selected_date; ?>" 
                       min="<?php echo date('Y-m-d'); ?>"
                       onchange="this.form.submit()">
            </form>
        </div>

        <?php
        // Get attendance summary
        $sql = "SELECT 
                COUNT(*) as total_scheduled,
                SUM(CASE WHEN attendance_status = 'present' THEN 1 ELSE 0 END) as total_present,
                SUM(CASE WHEN attendance_status = 'absent' THEN 1 ELSE 0 END) as total_absent
                FROM schedules 
                WHERE schedule_date = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $selected_date);
        $stmt->execute();
        $summary = $stmt->get_result()->fetch_assoc();
        ?>

        <div class="summary">
            <div class="summary-card">
                <h3>Total Scheduled</h3>
                <p><?php echo $summary['total_scheduled']; ?></p>
            </div>
            <div class="summary-card">
                <h3>Present</h3>
                <p class="status-present"><?php echo $summary['total_present']; ?></p>
            </div>
            <div class="summary-card">
                <h3>Absent</h3>
                <p class="status-absent"><?php echo $summary['total_absent']; ?></p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Employee Name</th>
                    <th>Batch</th>
                    <th>Shift</th>
                    <th>Status</th>
                    <th>Entry Time</th>
                    <th>Shift Time</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT s.*, e.name as employee_name, e.batch_number, 
                        sh.shift_name, sh.start_time as shift_start, sh.end_time as shift_end
                                                FROM schedules s
                        JOIN employees e ON s.employee_id = e.id
                        JOIN shifts sh ON s.shift_id = sh.id
                        WHERE s.schedule_date = ?";
                
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $selected_date);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['employee_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['batch_number']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['shift_name']) . "</td>";
                        echo "<td class='status-" . htmlspecialchars($row['attendance_status']) . "'>" . htmlspecialchars($row['attendance_status']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['attendance_time']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['shift_start']) . " - " . htmlspecialchars($row['shift_end']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No attendance records found for this date.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <a href="admin_panel.php" class="back-link">Back to Dashboard</a>

    </div>
</body>
</html>

<?php
$conn->close();
?>