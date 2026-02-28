<?php
require_once '../includes/db.php';
include '../includes/auth_check.php';
checkAuth('admin');

// Simple HTML Report Generation
$sql = "SELECT r.*, u.name as volunteer_name, u.email, e.title as event_title 
        FROM activity_reports r 
        JOIN users u ON r.volunteer_id = u.id 
        LEFT JOIN events e ON r.event_id = e.id 
        WHERE r.status = 'Approved'
        ORDER BY r.date DESC";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NSS Activity Report</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #eee; }
        .header { text-align: center; margin-bottom: 30px; }
        .print-btn { padding: 10px 20px; background: #333; color: #fff; border: none; cursor: pointer; display: block; margin-bottom: 20px; }
        @media print { .print-btn { display: none; } }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">Print / Save as PDF</button>
    
    <div class="header">
        <h1>NSS Volunteer Activity Report</h1>
        <p>Generated on: <?php echo date('Y-m-d H:i:s'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Volunteer Name</th>
                <th>Email</th>
                <th>Activity/Event</th>
                <th>Date</th>
                <th>Hours</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_hours = 0;
            if ($result->num_rows > 0): 
                while($row = $result->fetch_assoc()): 
                    $total_hours += $row['duration'];
            ?>
            <tr>
                <td><?php echo htmlspecialchars($row['volunteer_name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['event_title'] ? $row['event_title'] : $row['event_type']); ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><?php echo $row['duration']; ?></td>
                <td><?php echo htmlspecialchars($row['remarks']); ?></td>
            </tr>
            <?php endwhile; ?>
            <tr style="font-weight: bold; background: #f9f9f9;">
                <td colspan="4" style="text-align: right;">Total Hours:</td>
                <td><?php echo $total_hours; ?></td>
                <td></td>
            </tr>
            <?php else: ?>
            <tr><td colspan="6">No approved records found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
