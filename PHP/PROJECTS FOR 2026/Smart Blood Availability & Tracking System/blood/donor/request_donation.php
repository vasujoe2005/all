<?php
include '../includes/db.php';
include '../includes/session.php';

// Check if user is logged in and is a donor
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'donor') {
    header('Location: ../index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $eligible) {
    $donation_date = $_POST['donation_date'];
    $location = trim($_POST['location']);

    if (empty($donation_date) || empty($location)) {
        $message = 'Please fill in all fields.';
    } else {
        $donation_date_obj = new DateTime($donation_date);
        $today = new DateTime();
        if ($donation_date_obj <= $today) {
            $message = 'Donation date must be in the future.';
        } else {
            // Insert donation request
            $stmt = $pdo->prepare("INSERT INTO donations (donor_id, donation_date, location) VALUES (?, ?, ?)");
            if ($stmt->execute([$user_id, $donation_date, $location])) {
                $message = 'Donation request submitted successfully! You will be notified once it\'s confirmed.';
            } else {
                $message = 'Request submission failed. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Donation - Smart Blood System</title>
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
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">🩸 Smart Blood System</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard_donor.php">Dashboard</a>
                <a class="nav-link" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Request Donation</h2>
            <a href="dashboard_donor.php" class="btn btn-primary">Back to Dashboard</a>
        </div>

        <div class="card eligibility-card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Donation Eligibility</h5>
            </div>
            <div class="card-body">
                <?php if ($eligible): ?>
                    <div class="alert alert-success">
                        <h6>✅ You are eligible to donate blood!</h6>
                        <p>You can schedule your donation below.</p>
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

        <?php if ($message): ?>
            <div class="alert <?php echo strpos($message, 'successfully') !== false ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($eligible): ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Schedule Donation</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="donation_date" class="form-label">Donation Date</label>
                                <input type="date" class="form-control" id="donation_date" name="donation_date" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="location" name="location" placeholder="Enter donation center location" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Donation Request</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set minimum date to tomorrow
        const today = new Date();
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);
        const minDate = tomorrow.toISOString().split('T')[0];
        document.getElementById('donation_date').setAttribute('min', minDate);
    </script>
</body>
</html>
