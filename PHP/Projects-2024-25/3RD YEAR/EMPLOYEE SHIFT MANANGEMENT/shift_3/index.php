<?php
require_once 'config.php';
session_start();

// Get selected date (default to today if not set)
$selected_date = isset($_POST['selected_date']) ? $_POST['selected_date'] : date('Y-m-d');
$selected_time = isset($_POST['selected_time']) ? $_POST['selected_time'] : date('H:i');

// Handle attendance marking
if (isset($_POST['mark_attendance'])) {
    $schedule_id = $_POST['schedule_id'];
    $password = $_POST['password'];
    $attendance_date = $selected_date; // Use the selected date from the form
    $attendance_time = $_POST['attendance_time']; // Get the time from the modal form

    // Simple password verification (you should use proper authentication)
    if ($password === "123") { // Change this to a secure password
        $conn = getDBConnection();
        $sql = "UPDATE schedules SET attendance_status = 'present', attendance_date = ?, attendance_time = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $attendance_date, $attendance_time, $schedule_id);
        $stmt->execute();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Shift Management System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --morning-shift: #ff6b6b;
            --evening-shift: rgb(237, 76, 76);
            --night-shift: rgb(213, 34, 34);
            --present-color: #40c057;
        }

        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .admin-controls {
            display: flex;
            gap: 10px;
        }

        .admin-btn {
            background-color: #364fc7;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .datetime-picker {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .shift-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .shift-title {
            font-size: 1.5em;
            margin-bottom: 15px;
            color: #333;
        }

        .employee-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
        }

        .employee-card {
            padding: 15px;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            transition: transform 0.2s;
        }

        .employee-card:hover {
            transform: translateY(-2px);
        }

        .morning-shift { background-color: var(--morning-shift); }
        .evening-shift { background-color: var(--evening-shift); }
        .night-shift { background-color: var(--night-shift); }
        .present { background-color: var(--present-color) !important; }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            min-width: 300px;
        }

        .modal input {
            width: 95%;
            padding: 8px;
            margin: 10px 0;
        }

        .modal button {
            width: 100%;
            padding: 10px;
            background-color: #364fc7;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Employee Shift Management System</h1>
            <div class="admin-controls">
                <a href="adminlogin.php" class="admin-btn">Admin</a>
            </div>
        </div>

        <form method="POST" class="datetime-picker">
            <input type="date" name="selected_date" value="<?php echo $selected_date; ?>" onchange="this.form.submit()">
            <input type="time" name="selected_time" value="<?php echo $selected_time; ?>" onchange="this.form.submit()">
        </form>

        <?php
        $shifts = ['Morning Shift' => 'morning-shift', 
                  'Evening Shift' => 'evening-shift', 
                  'Night Shift' => 'night-shift'];

        foreach($shifts as $shift_name => $shift_class) {
            $conn = getDBConnection();
            $sql = "SELECT s.*, e.name as employee_name, e.batch_number 
                   FROM schedules s 
                   JOIN employees e ON s.employee_id = e.id 
                   JOIN shifts sh ON s.shift_id = sh.id 
                   WHERE s.schedule_date = ? AND sh.shift_name = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $selected_date, $shift_name);
            $stmt->execute();
            $result = $stmt->get_result();
            ?>
            <div class="shift-container">
                <h2 class="shift-title"><?php echo $shift_name; ?></h2>
                <div class="employee-grid">
                    <?php while($row = $result->fetch_assoc()): ?>
                        <div class="employee-card <?php echo $shift_class; ?> <?php echo $row['attendance_status'] === 'present' ? 'present' : ''; ?>"
                             onclick="showAttendanceModal(<?php echo $row['id']; ?>, '<?php echo $selected_time; ?>')">
 <div class="employee-name"><?php echo htmlspecialchars($row['employee_name']); ?></div>
                            <div class="batch-number">Batch <?php echo $row['batch_number']; ?></div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php
            $conn->close();
        }
        ?>
    </div>

    <!-- Attendance Modal -->
    <div id="attendanceModal" class="modal">
        <div class="modal-content">
            <h3>Mark Attendance</h3>
            <form method="POST">
                <input type="hidden" id="schedule_id" name="schedule_id">
                <input type="hidden" id="attendance_time" name="attendance_time">
                <input type="password" name="password" placeholder="Enter password" required>
                <button type="submit" name="mark_attendance">Mark Present</button>
            </form>
        </div>
    </div>

    <script>
        function showAttendanceModal(scheduleId, selectedTime) {
            const modal = document.getElementById('attendanceModal');
            document.getElementById('schedule_id').value = scheduleId;
            document.getElementById('attendance_time').value = selectedTime; // Set the selected time
            modal.style.display = 'block';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('attendanceModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>