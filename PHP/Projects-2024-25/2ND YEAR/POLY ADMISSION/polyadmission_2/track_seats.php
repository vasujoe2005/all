<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user role
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$user_role = $user['role'];

// Fetch seat availability for all courses from the courses table
$stmt = $conn->prepare("
    SELECT course_name, available_seats
    FROM courses
");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seat Availability</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 75%; /* Set the width of the table */
            border-collapse: collapse;
            margin: 20px auto; /* Center the table and add top margin */
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: rgb(76, 112, 175);
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: rgb(76, 112, 175);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
        }
        .back-link:hover {
            background: rgb(69, 84, 160);
        }
    </style>
</head>
<body>

<h1>Seat Availability</h1>
<div class="availability-list">
    <table>
        <tr>
            <th>Course</th>
            <th>Available Seats</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['course_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['available_seats']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='2'>No courses found.</td></tr>";
        }
        ?>
    </table>
</div>

<?php
// Set the back link based on user role
$back_link = ($user_role === 'admin') ? 'admin_dashboard.php' : 'dashboard.php';
?>

<a class="back-link" href="<?php echo htmlspecialchars($back_link); ?>">Back to Dashboard</a>

</body>
</html>