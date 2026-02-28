<?php
include '../includes/db.php';
include '../includes/session.php';

// Check if user is logged in and is a donor
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'donor') {
    header('Location: ../index.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user profile
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Check donation eligibility (90 days from last donation)
$stmt = $pdo->prepare("SELECT MAX(donation_date) as last_donation FROM donations WHERE donor_id = ? AND status = 'completed'");
$stmt->execute([$user_id]);
$last_donation = $stmt->fetch()['last_donation'];

$eligible = true;
$days_until_eligible = 0;
if ($last_donation) {
    $last_donation_date = new DateTime($last_donation);
    $today = new DateTime();
    $interval = $today->diff($last_donation_date);
    $days_since_last = $interval->days;

    if ($days_since_last < 90) {
        $eligible = false;
        $days_until_eligible = 90 - $days_since_last;
    }
}

// Get donation history count
$stmt = $pdo->prepare("SELECT COUNT(*) as total_donations FROM donations WHERE donor_id = ? AND status = 'completed'");
$stmt->execute([$user_id]);
$total_donations = $stmt->fetch()['total_donations'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard - Smart Blood System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #dc3545;
        }
        .navbar-brand, .navbar-nav .nav-link {
            color: white !important;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .card-header {
            background-color: #dc3545;
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }
        .btn-primary {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .btn-primary:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        .eligibility-card {
            border-left: 5px solid <?php echo $eligible ? '#28a745' : '#dc3545'; ?>;
        }
        .stats-card {
            text-align: center;
        }
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            color: #dc3545;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">🩸 Smart Blood System</a>
            <div class="navbar-nav ms-auto">
                <span class="nav-item nav-link">Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
                <a class="nav-link" href="update_profile.php">Profile</a>
                <a class="nav-link" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
                <div class="card eligibility-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Donation Eligibility</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($eligible): ?>
                            <div class="alert alert-success">
                                <h6>✅ You are eligible to donate blood!</h6>
                                <p>You can schedule your next donation.</p>
                                <a href="request_donation.php" class="btn btn-primary">Request to Donate</a>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <h6>⏳ Not eligible to donate yet</h6>
                                <p>You can donate again in <strong><?php echo $days_until_eligible; ?> days</strong>.</p>
                                <p>Last donation: <?php echo $last_donation; ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <a href="request_donation.php" class="btn btn-primary btn-lg w-100 <?php echo !$eligible ? 'disabled' : ''; ?>">
                                    Request Donation
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="donation_history.php" class="btn btn-outline-primary btn-lg w-100">
                                    View History
                                </a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <a href="update_profile.php" class="btn btn-outline-secondary btn-lg w-100">
                                    Update Profile
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="../logout.php" class="btn btn-outline-danger btn-lg w-100">
                                    Logout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card stats-card mb-4">
                    <div class="card-body">
                        <h6>Total Donations</h6>
                        <div class="stats-number"><?php echo $total_donations; ?></div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Profile Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                        <p><strong>Blood Group:</strong> <?php echo htmlspecialchars($user['blood_group']); ?></p>
                        <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
                        <p><strong>Member since:</strong> <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
