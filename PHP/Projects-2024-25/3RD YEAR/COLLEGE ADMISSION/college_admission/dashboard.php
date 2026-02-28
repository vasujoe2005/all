<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details including username
$stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$username = $user['username'];

// Fetch user applications with username
$stmt = $conn->prepare("SELECT a.*, u.username FROM applications a JOIN users u ON a.user_id = u.id WHERE a.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$applications = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        p {
            text-align: center;
            font-size: 18px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
        a {
            display: inline-block;
            margin: 10px 0;
            padding: 10px 15px;
            background-color: rgb(76, 112, 175);
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        a:hover {
            background-color: rgb(69, 84, 160);
        }
        .logout {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h1>Welcome to Your Dashboard, <?php echo htmlspecialchars($username); ?>!</h1>

    <h2>Your Applications</h2>
    <?php if ($applications->num_rows > 0): ?>
        <table>
            <tr>
                <th>Application ID</th>
                <th>Student Name</th>
                <th>Status</th>
                <th>Submitted On</th>
            </tr>
            <?php while ($application = $applications->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($application['id']); ?></td>
                    <td><?php echo htmlspecialchars($application['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($application['status']); ?></td>
                    <td><?php echo htmlspecialchars($application['created_at']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No applications found.</p>
    <?php endif; ?>
    
    <div class="logout">
        <a href="admission_form.php">Submit New Application</a>
        <a href="track_seats.php">Track Status</a>
        <a href="index.php">Logout</a>
    </div>
</body>
</html>