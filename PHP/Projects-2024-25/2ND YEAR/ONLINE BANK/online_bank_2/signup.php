<?php
session_start();
require_once 'config.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = $_POST['name'];
    $account_number = $_POST['account_number'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $ifsc_code = $_POST['ifsc_code'];
    $branch_name = $_POST['branch_name']; // Updated to branch_name
    $initial_balance = $_POST['initial_balance'];
    $pin = $_POST['pin'];
    $confirm_pin = $_POST['confirm_pin'];
    
    // Validate form data
    if ($pin !== $confirm_pin) {
        $error = "PINs do not match";
    } else {
        // Check if account number or email already exists
        $check_query = "SELECT * FROM users WHERE account_number = ? OR email = ?";
        $stmt = executeQuery($conn, $check_query, 'ss', [$account_number, $email]);
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Account number or email already exists";
        } else {
            // Process profile photo upload
            $profile_photo = "";
            if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] == 0) {
                $target_dir = "uploads/";
                
                // Create uploads directory if it doesn't exist
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                
                $target_file = $target_dir . time() . "_" . basename($_FILES["profile_photo"]["name"]);
                $uploadOk = 1;
                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                
                // Check if image file is a actual image
                $check = getimagesize($_FILES["profile_photo"]["tmp_name"]);
                if ($check === false) {
                    $error = "File is not an image.";
                    $uploadOk = 0;
                }
                
                // Check file size
                if ($_FILES["profile_photo"]["size"] > 500000) {
                    $error = "Sorry, your file is too large.";
                    $uploadOk = 0;
                }
                
                // Allow certain file formats
                if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                    $error = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                    $uploadOk = 0;
                }
                
                // If everything is ok, try to upload file
                if ($uploadOk == 1) {
                    if (move_uploaded_file($_FILES["profile_photo"]["tmp_name"], $target_file)) {
                        $profile_photo = $target_file;
                    } else {
                        $error = "Sorry, there was an error uploading your file.";
                    }
                }
            } else {
                $error = "Profile photo is required.";
            }
            
            // If no errors, insert user into database
            if (empty($error)) {
                // Updated 'branch' to 'branch_name' in the query
                $insert_query = "INSERT INTO users (name, account_number, phone, email, ifsc_code, branch_name, balance, pin, profile_photo) 
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = executeQuery($conn, $insert_query, 'ssssssdss', [
                    $name, $account_number, $phone, $email, $ifsc_code, $branch_name, $initial_balance, $pin, $profile_photo
                ]);
                
                if ($stmt) {
                    $success = "Account created successfully. You can now login.";
                    // Redirect to login page after 2 seconds
                    header("refresh:2;url=login.php");
                } else {
                    $error = "Error creating account. Please try again.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Loan Management System - Sign Up</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a2e; /* Dark blue background */
            color: #eaeaea; /* Light text color */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 120vh;
            margin: 0;
        }
        .signup-container {
            background-color: #16213e; /* Darker blue for the container */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            width: 400px; /* Adjusted width for better appearance */
            text-align: center;
        }
        h1 {
            color: #d5006d; /* Pink color */
            margin-bottom: 20px;
        }
        h2 {
            color: #ff6f61; /* Lighter pink color */
            margin-bottom: 20px;
        }
        input[type="text"], input[type="file"],input[type="email"], input[type="tel"], input[type="number"], input[type="password"] {
            width: 96%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #0f3460; /* Darker blue for input fields */
            color: #eaeaea; /* Light text color for input fields */
        }
        input[type="text"]::placeholder, input[type="email"]::placeholder, input[type="tel"]::placeholder, input[type="number"]::placeholder, input[type="password"]::placeholder {
            color: #eaeaea; /* Light placeholder text */
        }
        button {
            background-color: #d5006d; /* Pink color for button */
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        button:hover {
            background-color: #ff6f61; /* Lighter pink on hover */
        }
        .error {
            color: #ff4d4d; /* Red color for error messages */
            margin-bottom: 10px;
        }
        .success {
            color: #4caf50; /* Green color for success messages */
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h2>Sign Up</h2>
        
        <?php if(!empty($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>
        
        <?php if(!empty($success)): ?>
            <p class="success"><?php echo $success; ?></p>
        <?php endif; ?>
        
        <form method="post" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-column">
                    <input type="text" name="name" placeholder="Full Name" required>
                    <input type="text" name="account_number" placeholder="Account Number" required>
                    <input type="tel" name="phone" placeholder="Phone Number (e.g., +919876543210)" required>
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>
                <div class="form-column">
                    <input type="text" name="ifsc_code" placeholder="IFSC Code" required>
                    <input type="text" name="branch_name" placeholder="Branch Name" required> <!-- Updated to branch_name -->
                    <input type="number" name="initial_balance" placeholder="Initial Balance" step="0.01" min="0" required>
                    <input type="file" name="profile_photo" accept="image/*" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-column">
                    <input type="password" name="pin" placeholder="PIN (Numeric)" required>
                </div>
                <div class="form-column">
                    <input type="password" name="confirm_pin" placeholder="Confirm PIN" required>
                </div>
            </div>
            <button type="submit">Create Account</button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="login.php" style="color: #ff6f61;">Login here</a>
        </div>
    </div>
</body>
</html>