<?php
require_once '../includes/session.php';
require_once '../includes/db.php';

if (isLoggedIn()) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        flash('register_error', 'Passwords do not match', 'error');
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            flash('register_error', 'Email already exists', 'error');
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
            if ($stmt->execute([$name, $email, $hashed_password])) {
                flash('login_error', 'Registration successful! Please login.', 'success'); // Send to login
                header("Location: login.php");
                exit();
            } else {
                flash('register_error', 'Something went wrong', 'error');
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Online Cricket Ticket Booking and Stadium Seat Allocation</title>
    <style>
    :root {
        --primary-color: #1a237e; /* Deep Indigo */
        --secondary-color: #c62828; /* Deep Red for accents */
        --accent-color: #ffeb3b; /* Yellow for highlights */
        --text-color: #333;
        --bg-color: #f4f6f8;
        --card-bg: #fff;
        --success: #4caf50;
        --error: #f44336;
        --seat-available: #4caf50;
        --seat-booked: #f44336;
        --seat-selected: #2196f3;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: var(--bg-color);
        color: var(--text-color);
        line-height: 1.6;
    }

    /* Header */
    header {
        background-color: var(--primary-color);
        color: white;
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    header .logo {
        font-size: 1.5rem;
        font-weight: bold;
        text-decoration: none;
        color: white;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    nav ul {
        list-style: none;
        display: flex;
        gap: 20px;
    }

    nav a {
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }

    nav a:hover {
        color: var(--accent-color);
    }

    .container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    /* Buttons */
    .btn {
        display: inline-block;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 1rem;
        text-decoration: none;
        transition: background 0.3s;
    }

    .btn-primary {
        background-color: var(--primary-color);
        color: white;
    }

    .btn-primary:hover {
        background-color: #0d155a;
    }

    .btn-secondary {
        background-color: var(--secondary-color);
        color: white;
    }

    .btn-block {
        display: block;
        width: 100%;
    }

    /* Forms */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .form-control {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 1rem;
    }

    .card {
        background: var(--card-bg);
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 2rem;
        margin-bottom: 2rem;
    }

    /* Auth Pages */
    .auth-container {
        max-width: 400px;
        margin: 4rem auto;
    }

    /* Stadium Map */
    .stadium-container {
        text-align: center;
        margin: 2rem 0;
        overflow-x: auto;
    }

    .pitch {
        width: 300px;
        height: 150px;
        background-color: #8bc34a;
        margin: 20px auto;
        border-radius: 70px;
        border: 2px solid white;
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        font-weight: bold;
    }

    .seat-map {
        display: grid;
        gap: 10px;
        justify-content: center;
        margin-top: 20px;
    }

    .seat-row {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin-bottom: 10px;
    }

    .seat {
        width: 40px;
        height: 40px;
        border-radius: 8px 8px 0 0; /* Chair shape */
        background-color: var(--seat-available);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.8rem;
        position: relative;
        transition: transform 0.2s;
    }

    .seat:hover {
        transform: scale(1.1);
    }

    .seat.booked {
        background-color: var(--seat-booked);
        cursor: not-allowed;
        opacity: 0.7;
    }

    .seat.selected {
        background-color: var(--seat-selected);
        box-shadow: 0 0 10px var(--seat-selected);
    }

    .legend {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin: 20px 0;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .dot {
        width: 15px;
        height: 15px;
        border-radius: 50%;
    }

    /* Tables */
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 1rem 0;
    }

    table th, table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    table th {
        background-color: #f8f9fa;
        font-weight: 600;
    }

    /* Alerts */
    .alert {
        padding: 1rem;
        margin-bottom: 1rem;
        border-radius: 4px;
    }

    .alert-success {
        background-color: #e8f5e9;
        color: #2e7d32;
        border: 1px solid #c8e6c9;
    }

    .alert-error {
        background-color: #ffebee;
        color: #c62828;
        border: 1px solid #ffcdd2;
    }

    /* Match Card */
    .match-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: white;
        padding: 1.5rem;
        border-radius: 8px;
        margin-bottom: 1rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .teams {
        font-size: 1.2rem;
        font-weight: bold;
    }

    .match-info {
        color: #666;
    }

    .zone-container {
        background: #eee;
        padding: 10px;
        margin: 10px;
        border-radius: 8px;
    }

    .zone-title {
        font-weight: bold;
        margin-bottom: 5px;
    }
    </style>
</head>
<body>
    <div class="auth-container card">
        <h2 style="text-align: center; margin-bottom: 1.5rem;">Register</h2>
        <?php echo flash('register_error'); ?>
        <form method="POST" action="">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>
        <p style="margin-top: 1rem; text-align: center;">
            Already have an account? <a href="login.php">Login here</a>
        </p>
    </div>
</body>
</html>
