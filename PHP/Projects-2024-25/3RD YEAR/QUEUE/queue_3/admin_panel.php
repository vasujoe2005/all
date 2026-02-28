<?php
session_start();
require_once 'config.php';

// Check if logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin.php');
    exit;
}

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Handle token actions
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $tokenId = $_POST['token_id'] ?? 0;
    
    try {
        switch ($action) {
            case 'next':
                // First, mark current token as completed
                $conn->prepare("UPDATE tokens SET status = 'completed' WHERE status = 'current'")->execute();
                
                // If no specific tokenId provided, get highest priority waiting token
                if ($tokenId == 0) {
                    $stmt = $conn->prepare("SELECT token_id FROM tokens WHERE status = 'waiting' ORDER BY is_emergency DESC, token_id ASC LIMIT 1");
                    $stmt->execute();
                    $nextToken = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($nextToken) {
                        $tokenId = $nextToken['token_id'];
                    }
                }
                
                // Set next token as current
                if ($tokenId > 0) {
                    $stmt = $conn->prepare("UPDATE tokens SET status = 'current' WHERE token_id = ? AND status = 'waiting'");
                    $stmt->execute([$tokenId]);
                    $message = "Next patient is now being served";
                } else {
                    $message = "No patients waiting in queue";
                }
                break;
                
            case 'cancel':
                $stmt = $conn->prepare("UPDATE tokens SET status = 'cancelled' WHERE token_id = ? AND status IN ('waiting', 'current')");
                $stmt->execute([$tokenId]);
                $message = "Token has been cancelled";
                break;
                
            case 'prioritize':
                // Make the token highest priority by updating its record
                $stmt = $conn->prepare("UPDATE tokens SET is_emergency = 1 WHERE token_id = ? AND status = 'waiting'");
                $stmt->execute([$tokenId]);
                $message = "Token has been prioritized as emergency";
                break;
                
            case 'update':
                $patientName = $_POST['patient_name'] ?? '';
                $patientAge = $_POST['patient_age'] ?? null;
                $patientDob = $_POST['patient_dob'] ?? null;
                $patientPhone = $_POST['patient_phone'] ?? '';
                $patientEmail = $_POST['patient_email'] ?? '';
                $problem = $_POST['problem'] ?? '';
                $isEmergency = isset($_POST['is_emergency']) ? 1 : 0;
                
                if (empty($patientName)) {
                    $message = "Patient name cannot be empty";
                } else {
                    $stmt = $conn->prepare("UPDATE tokens SET 
                        patient_name = ?, patient_age = ?, patient_dob = ?, 
                        patient_phone = ?, patient_email = ?, problem = ?, 
                        is_emergency = ? WHERE token_id = ?");
                    $stmt->execute([$patientName, $patientAge, $patientDob, $patientPhone, $patientEmail, $problem, $isEmergency, $tokenId]);
                    $message = "Patient information updated successfully";
                }
                break;
        }
    } catch(PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// Get queue data
$stmt = $conn->prepare("SELECT * FROM tokens WHERE status = 'current' ORDER BY token_id LIMIT 1");
$stmt->execute();
$currentToken = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT * FROM tokens WHERE status = 'waiting' ORDER BY is_emergency DESC, token_id ASC");
$stmt->execute();
$waitingTokens = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get next token in queue (for display purposes)
$nextToken = null;
if (count($waitingTokens) > 0) {
    $nextToken = $waitingTokens[0];
}

// Get token details for editing
$editToken = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM tokens WHERE token_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editToken = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Government Hospital</title>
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
        .admin-controls {
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-primary {
            background-color: #023e73;
            color: white;
            border: none;
        }
        .btn-danger {
            background-color: #dc3545;
            color: white;
            border: none;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 30px;
        }
        .card-title {
            color: #1e5a96;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .current-token {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #e8f4ff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .token-details {
            flex: 1;
        }
        .token-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #1e5a96;
            margin-bottom: 10px;
        }
        .token-info {
            font-size: 1.1rem;
            margin-bottom: 5px;
        }
        .token-actions {
            display: flex;
            gap: 10px;
        }
        .queue-table {
            width: 100%;
            border-collapse: collapse;
        }
        .queue-table th, .queue-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .queue-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #555;
        }
        .queue-table tr:hover {
            background-color: #f5f5f5;
        }
        .queue-table .actions {
            display: flex;
            gap: 5px;
        }
        .queue-table .emergency {
            color: #dc3545;
            font-weight: bold;
        }
        .emergency-badge {
            display: inline-block;
            background-color: #ff5252;
            color: white;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-left: 5px;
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
        .form-title {
            margin-bottom: 20px;
            color: #1e5a96;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        .form-control:focus {
            border-color: #1e5a96;
            outline: none;
            box-shadow: 0 0 5px rgba(30,90,150,0.3);
        }
        .form-check {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }
        .form-check input {
            width: 16px;
            height: 16px;
        }
        .submit-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        .submit-btn:hover {
            background-color: #388e3c;
        }
        .footer {
            background-color: #1e5a96;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 50px;
        }
        .no-records {
            text-align: center;
            padding: 30px;
            color: #777;
            font-style: italic;
        }
        .next-in-queue {
            background-color: #f8f9fa;
            border-left: 4px solid #1e5a96;
            padding: 15px;
            margin-top: 20px;
            border-radius: 4px;
        }
        .serve-next-container {
            margin: 20px 0;
            text-align: center;
        }
        .serve-next-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 1.2rem;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        .serve-next-btn:hover {
            background-color: #388e3c;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <img src="include/govt.png" alt="Government Hospital Logo">
            <h1>Queue Management System for Public Services</h1>

        </div>
        <div class="admin-controls">
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-home"></i> Queue Display
            </a>
            <a href="?action=logout" class="btn btn-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
<h1 style="display: flex; justify-content: center; align-items: center; margin: 0;">Government Hospital</h1>


    <div class="container">
        <?php if ($message): ?>
        <div class="alert <?php echo strpos($message, 'Error') !== false ? 'alert-danger' : 'alert-success'; ?>">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>
        
        <div class="card">
            <h2 class="card-title">Current Token</h2>
            
            <?php if ($currentToken): ?>
            <div class="current-token">
                <div class="token-details">
                    <div class="token-number">
                        <?php echo htmlspecialchars($currentToken['token_number']); ?>
                        <?php if ($currentToken['is_emergency']): ?>
                        <span class="emergency-badge">EMERGENCY</span>
                        <?php endif; ?>
                    </div>
                    <div class="token-info"><strong>Patient:</strong> <?php echo htmlspecialchars($currentToken['patient_name']); ?></div>
                    <div class="token-info"><strong>Problem:</strong> <?php echo htmlspecialchars($currentToken['problem']); ?></div>
                    <div class="token-info"><strong>Phone:</strong> <?php echo htmlspecialchars($currentToken['patient_phone']); ?></div>
                </div>
                <div class="token-actions">
                    <form method="post" action="">
                        <input type="hidden" name="action" value="next">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-play"></i> Serve Next
                        </button>
                    </form>
                    <form method="post" action="">
                        <input type="hidden" name="token_id" value="<?php echo $currentToken['token_id']; ?>">
                        <input type="hidden" name="action" value="cancel">
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this token?')">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </form>
                </div>
            </div>

            <?php if ($nextToken): ?>
            <div class="next-in-queue">
                <strong>Next in Queue:</strong> Token <?php echo htmlspecialchars($nextToken['token_number']); ?> - 
                <?php echo htmlspecialchars($nextToken['patient_name']); ?>
                <?php if ($nextToken['is_emergency']): ?>
                <span class="emergency-badge">EMERGENCY</span>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <?php else: ?>
            <div class="no-records">
                <i class="fas fa-info-circle"></i> No patient is currently being served
            </div>
            
            <?php if ($nextToken): ?>
            <div class="serve-next-container">
                <form method="post" action="">
                    <input type="hidden" name="action" value="next">
                    <button type="submit" class="serve-next-btn">
                        <i class="fas fa-play"></i> Serve Next Patient
                    </button>
                </form>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
        
        <div class="card">
            <h2 class="card-title">Waiting Queue</h2>
            
            <?php if ($waitingTokens): ?>
            <table class="queue-table">
                <thead>
                    <tr>
                        <th>Token</th>
                        <th>Patient Name</th>
                        <th>Problem</th>
                        <th>Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($waitingTokens as $token): ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($token['token_number']); ?>
                            <?php if ($token['is_emergency']): ?>
                            <span class="emergency-badge">EMERGENCY</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($token['patient_name']); ?></td>
                        <td><?php echo htmlspecialchars(substr($token['problem'], 0, 50)) . (strlen($token['problem']) > 50 ? '...' : ''); ?></td>
                        <td><?php echo htmlspecialchars($token['patient_phone']); ?></td>
                        <td class="actions">
                            <?php if (!$token['is_emergency']): ?>
                            <form method="post" action="" style="display:inline;">
                                <input type="hidden" name="token_id" value="<?php echo $token['token_id']; ?>">
                                <input type="hidden" name="action" value="prioritize">
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-exclamation-circle"></i> Prioritize
                                </button>
                            </form>
                            <?php endif; ?>
                            
                            <a href="?edit=<?php echo $token['token_id']; ?>" class="btn btn-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            
                            <form method="post" action="" style="display:inline;">
                                <input type="hidden" name="token_id" value="<?php echo $token['token_id']; ?>">
                                <input type="hidden" name="action" value="cancel">
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this token?')">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="no-records">
                <i class="fas fa-info-circle"></i> No patients are currently waiting in queue
            </div>
            <?php endif; ?>
        </div>
        
        <?php if ($editToken): ?>
        <div class="card">
            <h2 class="form-title">Edit Patient Information</h2>
            
            <form method="post" action="">
                <input type="hidden" name="token_id" value="<?php echo $editToken['token_id']; ?>">
                <input type="hidden" name="action" value="update">
                
                <div class="form-group">
                    <label for="patient_name">Patient Name *</label>
                    <input type="text" id="patient_name" name="patient_name" class="form-control" 
                           value="<?php echo htmlspecialchars($editToken['patient_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="patient_age">Age</label>
                    <input type="number" id="patient_age" name="patient_age" class="form-control" 
                           value="<?php echo htmlspecialchars($editToken['patient_age'] ?? ''); ?>" min="0" max="120">
                </div>
                
                <div class="form-group">
                    <label for="patient_dob">Date of Birth</label>
                    <input type="date" id="patient_dob" name="patient_dob" class="form-control" 
                           value="<?php echo htmlspecialchars($editToken['patient_dob'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="patient_phone">Phone Number</label>
                    <input type="tel" id="patient_phone" name="patient_phone" class="form-control" 
                           value="<?php echo htmlspecialchars($editToken['patient_phone']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="patient_email">Email Address</label>
                    <input type="email" id="patient_email" name="patient_email" class="form-control" 
                           value="<?php echo htmlspecialchars($editToken['patient_email']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="problem">Medical Problem *</label>
                    <textarea id="problem" name="problem" class="form-control" rows="5" required><?php echo htmlspecialchars($editToken['problem']); ?></textarea>
                </div>
                
                <div class="form-check">
                    <input type="checkbox" id="is_emergency" name="is_emergency" 
                           <?php echo $editToken['is_emergency'] ? 'checked' : ''; ?>>
                    <label for="is_emergency">
                        <strong>Emergency Case</strong> - Patient requires immediate attention
                    </label>
                </div>
                
                <div style="margin-top: 20px;">
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-save"></i> Update Patient Information
                    </button>
                    <a href="admin_panel.php" class="btn btn-danger" style="margin-left: 10px;">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>

    <div class="footer">
        <p>&copy; <?php echo date("Y"); ?> Government Hospital Queue Management System</p>
    </div>
</body>
</html>