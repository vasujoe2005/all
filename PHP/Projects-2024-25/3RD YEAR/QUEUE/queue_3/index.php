<?php
session_start();
require_once 'config.php';

// Get queue statistics
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM tokens WHERE status='waiting'");
$stmt->execute();
$totalTokens = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$stmt = $conn->prepare("SELECT token_number, patient_name FROM tokens WHERE status='current' LIMIT 1");
$stmt->execute();
$current = $stmt->fetch(PDO::FETCH_ASSOC);
$currentToken = $current ? $current['token_number'] : "-";
$currentName = $current ? $current['patient_name'] : "-";

$stmt = $conn->prepare("SELECT token_number, patient_name FROM tokens WHERE status='waiting' ORDER BY is_emergency DESC, token_id ASC LIMIT 1");
$stmt->execute();
$next = $stmt->fetch(PDO::FETCH_ASSOC);
$nextToken = $next ? $next['token_number'] : "-";
$nextName = $next ? $next['patient_name'] : "-";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Government Hospital - Queue Management System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background-color: #f0f4f8;
            color: #333;
        }
        .header {
            background-color: #1e5a96;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .logo {
            display: flex;
            align-items: center;
        }
        .logo img {
            height: 50px;
            margin-right: 10px;
        }
        .admin-btn {
            background-color: #023e73;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .admin-btn:hover {
            background-color: #0056a4;
        }
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .queue-status {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-bottom: 40px;
        }
        .status-box {
            flex: 1;
            min-width: 300px;
            margin: 10px;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .status-box.total {
            border-top: 5px solid #4CAF50;
        }
        .status-box.current {
            border-top: 5px solid #2196F3;
        }
        .status-box.next {
            border-top: 5px solid #FF9800;
        }
        .status-box h2 {
            color: #555;
            margin-bottom: 15px;
            font-size: 1.4rem;
        }
        .status-box .number {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }
        .status-box .name {
            font-size: 1.2rem;
            color: #666;
        }
        .action-area {
            text-align: center;
            margin-top: 40px;
        }
        .get-token-btn {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 1.2rem;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .get-token-btn:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        .footer {
            background-color: #1e5a96;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 50px;
        }
        .emergency-note {
            margin-top: 10px;
            color: #e74c3c;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <img src="include/govt.png" alt="Government Hospital Logo">
            <h1>Queue Management System for Public Services</h1>

        </div>
        
        <a href="admin.php" class="admin-btn">
            <i class="fas fa-user-shield"></i> Admin
        </a>
    </div>

    <div class="container">
<h1 style="display: flex; justify-content: center; align-items: center; margin: 0;">Government Hospital</h1>

        <div class="queue-status">
            <div class="status-box total">
                <h2>Total Waiting</h2>
                <div class="number"><?php echo $totalTokens; ?></div>
                <div class="name">Patients in Queue</div>
            </div>
            
            <div class="status-box current">
                <h2>Now Serving</h2>
                <div class="number"><?php echo $currentToken; ?></div>
                <div class="name"><?php echo $currentName; ?></div>
            </div>
            <div class="status-box next">
                <h2>Up Next</h2>
                <div class="number"><?php echo $nextToken; ?></div>
                <div class="name"><?php echo $nextName; ?></div>
            </div>
        </div>

        <div class="action-area">
            <a href="get_token.php">
                <button class="get-token-btn">
                    <i class="fas fa-ticket-alt"></i> Get a Token
                </button>
            </a>
            <p class="emergency-note">* Emergency cases will be prioritized</p>
        </div>
    </div>

    <div class="footer">
        <p>&copy; <?php echo date("Y"); ?> Government Hospital Queue Management System</p>
    </div>
</body>
</html>