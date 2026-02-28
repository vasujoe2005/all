<?php
session_start();
require_once 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$query = "SELECT * FROM users WHERE user_id = ?";
$stmt = executeQuery($conn, $query, 'i', [$user_id]);
$user = $stmt->get_result()->fetch_assoc();

// Fetch active loan details
$loan_query = "SELECT l.*, lt.name as loan_type 
               FROM loans l
               JOIN loan_types lt ON l.loan_type_id = lt.loan_type_id
               WHERE l.user_id = ? AND l.status IN ('ACTIVE', 'PENDING')";
$stmt = executeQuery($conn, $loan_query, 'i', [$user_id]);
$active_loan = $stmt->get_result()->fetch_assoc();

// Handle profile photo upload
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['profile_photo'])) {
    // Check if the user already has a profile photo
    if (!empty($user['profile_photo'])) {
        $error = "You can only upload your profile photo once.";
    } else {
        $target_dir = "uploads/";
        
        // Create uploads directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $target_file = $target_dir . basename($_FILES["profile_photo"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["profile_photo"]["tmp_name"]);
        if ($check !== false) {
            $uploadOk = 1;
        } else {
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
                // Update user's profile photo in database
                $update_query = "UPDATE users SET profile_photo = ? WHERE user_id = ?";
                $stmt = executeQuery($conn, $update_query, 'si', [$target_file, $user_id]);
                
                // Refresh user data
                $query = "SELECT * FROM users WHERE user_id = ?";
                $stmt = executeQuery($conn, $query, 'i', [$user_id]);
                $user = $stmt->get_result()->fetch_assoc();
            } else {
                $error = "Sorry, there was an error uploading your file.";
            }
        }
    }
}

// Logout functionality
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Account Details</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a2e; /* Dark blue background */
            color: #eaeaea; /* Light text color */
        }
        .account-details-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #16213e; /* Darker blue for the container */
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        h1 {
            color: #d5006d; /* Pink color */
        }
        .profile-section {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .profile-photo img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 2px solid #d5006d; /* Pink color */
            margin-right: 20px;
        }
        .account-info {
            flex: 1;
        }
        .quick-actions {
            margin-top: 20px;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 10px 15px;
            background-color: #d5006d; /* Pink color */
            color: white;
            text-decoration: none;
            border-radius: 5 px;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #ff6f61; /* Lighter pink */
        }
        .logout-button {
            background-color: #007bff; /* Blue color */
            padding: 10px 15px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-top: 20px;
        }
        .logout-button:hover {
            background-color: #0056b3; /* Darker blue */
        }
        .active-loan-section {
            margin-top: 20px;
            padding: 15px;
            background-color:#16213e;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="account-details-container">
        <h1>Account Details</h1>
        
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

        <div class="profile-section">
            <div class="profile-photo">
                <?php 
                $profile_photo = $user['profile_photo'] ?? 'uploads/default-profile.png';
                echo "<img src='" . htmlspecialchars($profile_photo) . "' alt='Profile Photo'>"; 
                ?>
                
                <form method="post" enctype="multipart/form-data" class="photo-upload">
                    <?php if (empty($user['profile_photo'])): ?>
                        <input type="file" name="profile_photo" accept="image/*">
                        <button type="submit">Upload Photo</button>
                    <?php else: ?>
                        <p>Profile photo uploaded.</p>
                    <?php endif; ?>
                </form>
            </div>

            <div class="account-info">
                <h2><?php echo htmlspecialchars($user['name']); ?></h2>
                <p><strong>Account Number:</strong> <?php echo htmlspecialchars($user['account_number']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>IFSC Code:</strong> <?php echo htmlspecialchars($user['ifsc_code']); ?></p>
                <p><strong>Branch:</strong> <?php echo htmlspecialchars($user['branch_name']); ?></p>
                <p><strong>Current Balance:</strong> ₹<?php echo number_format($user['balance'], 2); ?></p>
            </div>
        </div>

        <div class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="action-buttons">
                <a href="deposit_withdrawal.php" class="btn">Deposit/Withdraw</a>
                <a href="loan_application.php" class="btn">Apply for Loan</a>
                <?php if($active_loan): ?>
                    <a href="loan_repayment.php" class="btn">Loan Repayment</a>
                <?php endif; ?>
            </div>
        </div>

        <?php if($active_loan): ?>
        <div class="active-loan-section">
            <h2>Active Loan</h2>
            <div class="loan-details">
                <p><strong>Loan Type:</strong> <?php echo htmlspecialchars($active_loan['loan_type']); ?></p>
                <p><strong>Loan Amount:</strong> ₹<?php echo number_format($active_loan['amount'], 2); ?></p>
                <p><strong>Status:</strong> <?php echo htmlspecialchars($active_loan['status']); ?></p>
            </div>
        </div>
        <?php endif; ?>

        <a href="?action=logout" class="logout-button">Logout</a>
    </div>
</body>
</html>