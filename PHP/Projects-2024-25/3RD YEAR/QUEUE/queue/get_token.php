<?php
session_start();
require_once 'config.php';

$message = '';
$showPopup = false;
$tokenData = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $patientName = $_POST['patient_name'] ?? '';
    $patientAge = $_POST['patient_age'] ?? null;
    $patientDob = $_POST['patient_dob'] ?? null;
    $patientPhone = $_POST['patient_phone'] ?? '';
    $patientEmail = $_POST['patient_email'] ?? '';
    $problem = $_POST['problem'] ?? '';
    $isEmergency = isset($_POST['is_emergency']) ? 1 : 0;
    
    // Basic validation
    if (empty($patientName)) {
        $message = "Patient name is required";
    } else {
        try {
            $tokenNumber = generateTokenNumber();
            
            $stmt = $conn->prepare("INSERT INTO tokens (token_number, patient_name, patient_age, patient_dob, patient_phone, patient_email, problem, is_emergency) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$tokenNumber, $patientName, $patientAge, $patientDob, $patientPhone, $patientEmail, $problem, $isEmergency]);
            
            $message = "Token created successfully!";
            $showPopup = true;
            $tokenData = [
                'name' => $patientName,
                'token' => $tokenNumber,
                'emergency' => $isEmergency
            ];
        } catch(PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get a Token - Government Hospital</title>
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
        .home-btn {
            background-color: #023e73;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
            text-decoration: none;
        }
        .home-btn:hover {
            background-color: #0056a4;
        }
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .form-title {
            text-align: center;
            margin-bottom: 30px;
            color: #1e5a96;
            font-size: 1.8rem;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        .form-control:focus {
            border-color: #1e5a96;
            outline: none;
            box-shadow: 0 0 5px rgba(30,90,150,0.3);
        }
        .emergency-checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
            padding: 15px;
            background-color: #ffeeee;
            border-radius: 4px;
            border: 1px solid #ffcccc;
        }
        .emergency-checkbox input {
            width: 20px;
            height: 20px;
        }
        .submit-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 1rem;
            border-radius: 4px;
            cursor: pointer;
            display: block;
            width: 100%;
            margin-top: 20px;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .submit-btn:hover {
            background-color: #388e3c;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-success {
            background-color: #dff0d8;
            border: 1px solid #d0e9c6;
            color: #3c763d;
        }
        .alert-danger {
            background-color: #f2dede;
            border: 1px solid #ebcccc;
            color: #a94442;
        }
        .footer {
            background-color: #1e5a96;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 50px;
        }

        /* Popup styling */
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .popup-content {
            background-color: white;
            width: 90%;
            max-width: 500px;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            text-align: center;
        }
        .token-number {
            font-size: 3rem;
            font-weight: bold;
            margin: 20px 0;
            color: #1e5a96;
        }
        .emergency-badge {
            display: inline-block;
            background-color: #ff5252;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-top: 10px;
        }
        .close-popup {
            margin-top: 20px;
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
        }
        .close-popup:hover {
            background-color: #5a6268;
        }
        .required {
            color: red;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <img src="include/govt.png" alt="Government Hospital Logo">
            <h1>Queue Management System for Public Services</h1>

        </div>
        <a href="index.php" class="home-btn">
            <i class="fas fa-home"></i> Back to Home
        </a>
    </div>
<h1 style="display: flex; justify-content: center; align-items: center; height:5vh; margin: 2vh;">Government Hospital</h1>

    <div class="container">

        <h2 class="form-title">Register for a Queue Token</h2>
        
        <?php if ($message && !$showPopup): ?>
        <div class="alert <?php echo strpos($message, 'Error') !== false ? 'alert-danger' : 'alert-success'; ?>">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>
        
        <form method="post" action="">
            <div class="form-group">
                <label for="patient_name">Patient Name <span class="required">*</span></label>
                <input type="text" id="patient_name" name="patient_name" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="patient_age">Age</label>
                <input type="number" id="patient_age" name="patient_age" class="form-control" min="0" max="120">
            </div>
            
            <div class="form-group">
                <label for="patient_dob">Date of Birth</label>
                <input type="date" id="patient_dob" name="patient_dob" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="patient_phone">Phone Number</label>
                <input type="tel" id="patient_phone" name="patient_phone" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="patient_email">Email Address</label>
                <input type="email" id="patient_email" name="patient_email" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="problem">Describe Your Medical Problem <span class="required">*</span></label>
                <textarea id="problem" name="problem" class="form-control" rows="5" required></textarea>
            </div>
            
            <div class="emergency-checkbox">
                <input type="checkbox" id="is_emergency" name="is_emergency">
                <label for="is_emergency">
                    <strong>This is an Emergency Case</strong> - Check this box if the patient requires immediate attention
                </label>
            </div>
            
            <button type="submit" class="submit-btn">Generate Token</button>
        </form>
    </div>
    
    <?php if ($showPopup && $tokenData): ?>
    <div class="popup-overlay" id="tokenPopup">
        <div class="popup-content">
            <h2>Your Token has been Generated</h2>
            <p>Patient: <strong><?php echo htmlspecialchars($tokenData['name']); ?></strong></p>
            <div class="token-number"><?php echo htmlspecialchars($tokenData['token']); ?></div>
            <?php if ($tokenData['emergency']): ?>
            <div class="emergency-badge">EMERGENCY</div>
            <?php endif; ?>
            <p>Please keep this token number for reference</p>
            <p>You will be called when it's your turn</p>
            <button class="close-popup" onclick="window.location='index.php'">Return to Queue Status</button>
        </div>
    </div>
    <?php endif; ?>

    <div class="footer">
        <p>&copy; <?php echo date("Y"); ?> Government Hospital Queue Management System</p>
    </div>
</body>
</html>