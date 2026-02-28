<?php 
require_once 'config.php'; 
session_start(); 

$admin_password = "admin123"; // Change this to a secure password 

if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    if (isset($_POST['admin_login'])) { 
        if ($_POST['password'] === $admin_password) { 
            $_SESSION['is_admin'] = true; 
            header("Location: admin_panel.php"); // Redirect to admin panel 
            exit(); 
        } else { 
            $error = "Invalid password"; 
        } 
    } 
} 
?> 

<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Admin Login</title> 
    <style> 
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f6fa;
        }

        .container {
            max-width: 400px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }

        h1 {
            color: #364fc7;
            text-align: center;
            margin-bottom: 20px;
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
            width: 100%;
        }

        button:hover {
            opacity: 0.9;
        }

        .error {
            color: #e03131;
            margin-bottom: 15px;
            text-align: center;
        }
    </style> 
</head> 
<body> 
    <div class="container">
        <h1>Admin Login</h1> 
        <?php if (isset($error)): ?> 
            <div class="error">
                <?php echo $error; ?>
            </div> 
        <?php endif; ?> 
        <form method="POST"> 
            <div class="form-group">
                <label for="password">Admin Password:</label> 
                <input type="password" name="password" id="password" required> 
            </div>
            <button type="submit" name="admin_login">Login</button> 
        </form> 
    </div>
</body> 
</html>