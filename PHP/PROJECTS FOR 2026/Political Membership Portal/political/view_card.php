<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';
$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : $_SESSION['user_id'];

$sql = "SELECT * FROM memberships WHERE user_id='$user_id' AND status='approved'";
$result = $conn->query($sql);
$membership = $result->fetch_assoc();

$message = '';
if (!$membership) {
    $message = "Membership not approved yet.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership Card - TVK Portal</title>
    <style>
/* Government Website Inspired Styles */

/* General Styles */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f8f9fa;
    color: #212529;
    line-height: 1.6;
    font-size: 16px;
}

header {
    background-color: #1c5d99; /* Dark blue for government feel */
    color: white;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.logo {
    display: flex;
    align-items: center;
}

.logo img {
    width: 60px;
    height: 60px;
    margin-right: 15px;
    border-radius: 4px;
}

.logo h1 {
    margin: 0;
    font-size: 1.5em;
    font-weight: 600;
}

.login-btn, .back-btn, .logout-btn {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 4px;
    font-weight: 500;
    transition: background-color 0.3s ease;
}

.login-btn:hover, .back-btn:hover, .logout-btn:hover {
    background-color: #0056b3;
}

main {
    padding: 30px 20px;
    max-width: 1200px;
    margin: 0 auto;
    flex: 1;
}

/* Typography */
h1, h2, h3, h4, h5, h6 {
    font-weight: 600;
    margin-bottom: 1rem;
    color: #1c5d99;
}

h1 { font-size: 2.5em; }
h2 { font-size: 2em; }
h3 { font-size: 1.75em; }
h4 { font-size: 1.5em; }
h5 { font-size: 1.25em; }
h6 { font-size: 1em; }

p {
    margin-bottom: 1rem;
}

/* Membership Card */
.card {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.2);
    padding: 0;
    margin: 20px auto;
    border: 3px solid #1c5d99;
    max-width: 600px;
    position: relative;
    overflow: hidden;
}

.card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 40px;
    background: linear-gradient(90deg, #1c5d99 0%, #2c5aa0 50%, #1c5d99 100%);
    border-radius: 9px 9px 0 0;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 30px 10px;
    background: rgba(255,255,255,0.9);
    position: relative;
    z-index: 1;
}

.vijay-photo {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    border: 3px solid #1c5d99;
}

.tvk-title {
    font-size: 1.8em;
    font-weight: bold;
    color: #1c5d99;
    text-align: center;
    flex: 1;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
}

.tvk-logo {
    width: 60px;
    height: 60px;
}

.card-body {
    display: flex;
    padding: 20px 30px;
    background: rgba(255,255,255,0.95);
}

.card-photo-section {
    flex: 0 0 150px;
    text-align: center;
    margin-right: 20px;
}

.card-photo {
    width: 120px;
    height: 120px;
    border-radius: 8px;
    border: 2px solid #1c5d99;
    object-fit: cover;
}

.card-details {
    flex: 1;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.detail-item {
    display: flex;
    margin-bottom: 8px;
}

.detail-label {
    font-weight: bold;
    color: #1c5d99;
    min-width: 120px;
    font-size: 0.85em;
}

.detail-value {
    color: #333;
    font-size: 0.85em;
}

.card-footer {
    background: #1c5d99;
    color: white;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.membership-id {
    font-size: 1.2em;
    font-weight: bold;
    letter-spacing: 1px;
}

.barcode {
    font-family: monospace;
    font-size: 1.5em;
    letter-spacing: -1px;
    color: #000;
    background: white;
    padding: 5px 10px;
    border-radius: 4px;
}

/* Button Styles */
button {
    background-color: #1c5d99;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 500;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #15406a;
}

/* Accessibility */
@media (max-width: 768px) {
    header {
        flex-direction: column;
        text-align: center;
    }

    .logo h1 {
        font-size: 1.2em;
        margin-top: 10px;
    }

    main {
        padding: 20px 10px;
    }

    .card-info {
        flex-direction: column;
    }

    .left-column, .right-column {
        width: 100%;
    }
}

/* Focus styles for accessibility */
button:focus, a:focus, input:focus, select:focus, textarea:focus {
    outline: 2px solid #1c5d99;
    outline-offset: 2px;
}
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="https://m.media-amazon.com/images/I/41Ewz9+JIrL.jpg" alt="TVK Logo">
            <h1 style="color: white;">POLITICAL MEMBERSHIP PORTAL</h1>

        </div>
        <a href="logout.php" class="logout-btn">Logout</a>
    </header>
    <main>
        <?php if ($message): ?>
            <div style="text-align: center; padding: 50px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h2 style="color: #dc3545;">Membership Not Approved</h2>
                <p><?php echo $message; ?></p>
                <button class="back-btn" onclick="window.location.href='dashboard.php'">Back to Dashboard</button>
            </div>
        <?php else: ?>
            <h2>Your Membership Card</h2>
            <div class="card">
                <div class="card-header">
                    <img src="https://pbs.twimg.com/profile_images/1837200576779563009/EcHkTM-M_400x400.jpg" alt="Vijay Photo" class="vijay-photo">
                    <h3 class="tvk-title">Tamilaga Vettri Kazhagam</h3>
                    <img src="https://m.media-amazon.com/images/I/41Ewz9+JIrL.jpg" alt="TVK Logo" class="tvk-logo">
                </div>
                <div class="card-body">
                    <div class="card-details">
                        <div class="detail-item">
                            <span class="detail-label">Name:</span>
                            <span class="detail-value"><?php echo $membership['full_name']; ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Father's Name:</span>
                            <span class="detail-value"><?php echo $membership['father_name']; ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Date of Birth:</span>
                            <span class="detail-value"><?php echo $membership['dob']; ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Gender:</span>
                            <span class="detail-value"><?php echo $membership['gender']; ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Blood Group:</span>
                            <span class="detail-value"><?php echo $membership['blood_group'] ?: 'Not specified'; ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Mobile:</span>
                            <span class="detail-value"><?php echo $membership['mobile']; ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Address:</span>
                            <span class="detail-value"><?php echo $membership['address']; ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Role:</span>
                            <span class="detail-value"><?php echo $membership['role'] ?: $membership['membership_type']; ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Assigned District:</span>
                            <span class="detail-value"><?php echo $membership['assigned_district'] ?: 'Not assigned'; ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Voter ID:</span>
                            <span class="detail-value"><?php echo $membership['voter_id']; ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Status:</span>
                            <span class="detail-value">Approved</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Approval Date:</span>
                            <span class="detail-value"><?php echo $membership['approval_date']; ?></span>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="membership-id">ID: <?php echo $membership['membership_id']; ?></div>
                    <div class="barcode">|||||||<?php echo substr($membership['membership_id'], -6); ?>|||||||</div>
                </div>
            </div>
            <button class="back-btn" onclick="window.location.href='dashboard.php'">Back to Dashboard</button>
        <?php endif; ?>
    </main>
</body>
</html>
