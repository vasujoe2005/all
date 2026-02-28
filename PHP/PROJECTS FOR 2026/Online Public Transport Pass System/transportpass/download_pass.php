<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'config/db.php';

if (!isset($_GET['id'])) die("Invalid ID");

$pass_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch pass details with validation
$sql = "SELECT p.*, u.fullname, u.email, c.name as cat_name 
        FROM passes p 
        JOIN users u ON p.user_id = u.id 
        JOIN pass_categories c ON p.category_id = c.id 
        WHERE p.id = ? AND p.status = 'approved'";

// Allow admin to download any, user only their own
if ($_SESSION['role'] !== 'admin') {
    $sql .= " AND p.user_id = ?";
}

$stmt = $conn->prepare($sql);
if ($_SESSION['role'] !== 'admin') {
    $stmt->bind_param("ii", $pass_id, $user_id);
} else {
    $stmt->bind_param("i", $pass_id);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Pass not found or not authorized.");
}

$pass = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>e-Pass - <?php echo $pass['pass_id']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inconsolata:wght@400;700&family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            margin: 0;
        }
        .ticket {
            background: white;
            width: 350px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            overflow: hidden;
            position: relative;
        }
        .header {
            background: linear-gradient(135deg, #00f2fe, #4facfe);
            padding: 1.5rem;
            text-align: center;
            color: #000;
        }
        .header h1 { margin: 0; font-size: 1.5rem; }
        .header p { margin: 0.2rem 0 0 0; font-size: 0.9rem; opacity: 0.8; }
        
        .content { padding: 2rem; }
        
        .info-group { margin-bottom: 1rem; }
        .label { font-size: 0.8rem; color: #64748b; text-transform: uppercase; letter-spacing: 1px; }
        .value { font-size: 1.1rem; font-weight: 700; color: #1e293b; }
        
        .route {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 1.5rem 0;
            background: #f8fafc;
            padding: 1rem;
            border-radius: 8px;
        }
        
        .qr-area {
            text-align: center;
            margin-top: 2rem;
            border-top: 2px dashed #cbd5e1;
            padding-top: 1.5rem;
        }
        
        .print-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 10px 20px;
            background: #0f172a;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        @media print {
            .print-btn { display: none; }
            body { background: white; }
            .ticket { box-shadow: none; border: 1px solid #ddd; }
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            <h1>Online Public Transport Pass System</h1>
            <p>Official Travel Document</p>
        </div>
        
        <div class="content">
            <div class="info-group">
                <div class="label">Passenger</div>
                <div class="value"><?php echo $pass['fullname']; ?></div>
            </div>
            
            <div class="info-group">
                <div class="label">Pass Type</div>
                <div class="value"><?php echo $pass['cat_name']; ?></div>
            </div>
            
            <div class="route">
                <div>
                    <div class="label">From</div>
                    <div class="value"><?php echo $pass['source']; ?></div>
                </div>
                <div style="font-size: 1.5rem;">➔</div>
                <div style="text-align: right;">
                    <div class="label">To</div>
                    <div class="value"><?php echo $pass['destination']; ?></div>
                </div>
            </div>
            
            <div style="display: flex; justify-content: space-between;">
                <div class="info-group">
                    <div class="label">Valid From</div>
                    <div class="value"><?php echo date('d M Y', strtotime($pass['issue_date'])); ?></div>
                </div>
                <div class="info-group" style="text-align: right;">
                    <div class="label">Valid Until</div>
                    <div class="value"><?php echo date('d M Y', strtotime($pass['expiry_date'])); ?></div>
                </div>
            </div>
            
            <div class="qr-area">
                <!-- Using a placeholder QR API -->
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=<?php echo $pass['pass_id']; ?>" alt="QR Code">
                <div class="value" style="font-family: 'Inconsolata', monospace; margin-top: 0.5rem;"><?php echo $pass['pass_id']; ?></div>
            </div>
        </div>
    </div>
    
    <button class="print-btn" onclick="window.print()">Print Pass</button>
</body>
</html>
