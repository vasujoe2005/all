<?php
include '../includes/db.php';
include '../includes/session.php';

// Check if user is logged in and is a receiver
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'receiver') {
    header('Location: ../index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

$donors = [];
$selected_donor = null;
$donor_history = [];
$stock_request = false;
$requested_blood_group = isset($_GET['blood_group']) ? $_GET['blood_group'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['search'])) {
        $blood_group = $_POST['blood_group'];
        $location = trim($_POST['location']);

        // Search donors by blood group and location (matching donation locations)
        $query = "
            SELECT DISTINCT u.*,
                   COUNT(CASE WHEN d.status = 'completed' THEN 1 END) as total_donations,
                   MAX(CASE WHEN d.status = 'completed' THEN d.donation_date END) as last_donation_date,
                   COUNT(CASE WHEN d.status = 'completed' THEN 1 END) as available_donations
            FROM users u
            LEFT JOIN donations d ON u.id = d.donor_id
            WHERE u.role = 'donor' AND u.blood_group = ?
            AND (d.status = 'completed' OR d.id IS NULL)
        ";

        $params = [$blood_group];

        if (!empty($location)) {
            $query .= " AND (u.address LIKE ? OR d.location LIKE ?)";
            $params[] = "%$location%";
            $params[] = "%$location%";
        }

        $query .= " GROUP BY u.id ORDER BY u.name";

        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $donors = $stmt->fetchAll();
    } elseif (isset($_POST['view_donor'])) {
        $donor_id = $_POST['donor_id'];

        // Get donor details
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'donor'");
        $stmt->execute([$donor_id]);
        $selected_donor = $stmt->fetch();

        // Get donor donation history
        $stmt = $pdo->prepare("SELECT * FROM donations WHERE donor_id = ? ORDER BY donation_date DESC");
        $stmt->execute([$donor_id]);
        $donor_history = $stmt->fetchAll();
    } elseif (isset($_POST['request_blood'])) {
        $donor_id = isset($_POST['donor_id']) ? $_POST['donor_id'] : null;
        $request_type = $_POST['request_type'];
        $location = trim($_POST['request_location']);

        if (empty($location)) {
            $message = 'Please enter a location for the request.';
        } else {
            // Check if this is a stock request
            if (isset($_POST['stock_request']) && $_POST['stock_request'] == '1') {
                $blood_group = $_POST['blood_group'];
                $priority = ($request_type === 'emergency') ? 1 : 0;

                $stmt = $pdo->prepare("INSERT INTO requests (receiver_id, donor_id, blood_group, location, request_type, priority, status) VALUES (?, NULL, ?, ?, ?, ?, 'pending')");
                if ($stmt->execute([$user_id, $blood_group, $location, $request_type, $priority])) {
                    $message = 'Blood request from stock submitted successfully! You will be notified once it\'s processed.';
                } else {
                    $message = 'Request submission failed. Please try again.';
                }
            } else {
                // Donor request
                if (!$donor_id) {
                    $message = 'Invalid donor selected.';
                } else {
                    // Get donor's blood group
                    $stmt = $pdo->prepare("SELECT blood_group FROM users WHERE id = ?");
                    $stmt->execute([$donor_id]);
                    $donor = $stmt->fetch();

                    if ($donor) {
                        $priority = ($request_type === 'emergency') ? 1 : 0;

                        $stmt = $pdo->prepare("INSERT INTO requests (receiver_id, donor_id, blood_group, location, request_type, priority) VALUES (?, ?, ?, ?, ?, ?)");
                        if ($stmt->execute([$user_id, $donor_id, $donor['blood_group'], $location, $request_type, $priority])) {
                            $message = 'Blood request submitted successfully! You will be notified once it\'s processed.';
                        } else {
                            $message = 'Request submission failed. Please try again.';
                        }
                    } else {
                        $message = 'Invalid donor selected.';
                    }
                }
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
    <title>Request Blood - Smart Blood System</title>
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
        .donor-card {
            transition: transform 0.2s;
        }
        .donor-card:hover {
            transform: translateY(-2px);
        }
        .emergency-radio {
            color: #dc3545;
            font-weight: bold;
        }
        .status-badge {
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">🩸 Smart Blood System</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard_receiver.php">Dashboard</a>
                <a class="nav-link" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><?php echo $requested_blood_group ? 'Request Blood from Stock' : 'Request Blood from Donor'; ?></h2>
            <a href="dashboard_receiver.php" class="btn btn-primary">Back to Dashboard</a>
        </div>

        <?php if ($message): ?>
            <div class="alert <?php echo strpos($message, 'successfully') !== false ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($requested_blood_group): ?>
            <!-- Stock Request Form -->
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Request Blood from Stock</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <p><strong>Blood Group:</strong> <?php echo htmlspecialchars($requested_blood_group); ?></p>
                            </div>
                            <form method="POST">
                                <input type="hidden" name="stock_request" value="1">
                                <input type="hidden" name="blood_group" value="<?php echo htmlspecialchars($requested_blood_group); ?>">

                                <div class="mb-3">
                                    <label class="form-label">Request Type</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="request_type" id="normal_stock" value="normal" checked>
                                        <label class="form-check-label" for="normal_stock">
                                            Normal Request
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="request_type" id="emergency_stock" value="emergency">
                                        <label class="form-check-label emergency-radio" for="emergency_stock">
                                            Emergency Request
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="request_location_stock" class="form-label">Your Location *</label>
                                    <input type="text" class="form-control" id="request_location_stock" name="request_location" required>
                                </div>

                                <button type="submit" name="request_blood" class="btn btn-primary w-100">Submit Request</button>
                            </form>
                        </div>
                    </div>

                    <div class="mt-3">
                        <a href="search_blood.php" class="btn btn-outline-secondary w-100">Back to Search</a>
                    </div>
                </div>
            </div>
        <?php elseif (!$selected_donor): ?>
            <!-- Search Form -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Search for Donors</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="blood_group" class="form-label">Blood Group *</label>
                                <select class="form-control" id="blood_group" name="blood_group" required>
                                    <option value="">Select Blood Group</option>
                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="location" class="form-label">Location/City</label>
                                <input type="text" class="form-control" id="location" name="location" placeholder="Enter city or location">
                            </div>
                        </div>
                        <button type="submit" name="search" class="btn btn-primary">Search Donors</button>
                    </form>
                </div>
            </div>

            <!-- Search Results -->
            <?php if (!empty($donors)): ?>
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Available Donors</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($donors as $donor): ?>
                                <div class="col-md-6 mb-3">
                                    <div class="card donor-card h-100">
                                        <div class="card-body">
                                            <h6 class="card-title"><?php echo htmlspecialchars($donor['name']); ?></h6>
                                            <p class="card-text">
                                                <strong>Blood Group:</strong> <?php echo $donor['blood_group']; ?><br>
                                                <strong>Phone:</strong> <?php echo htmlspecialchars($donor['phone']); ?><br>
                                                <strong>Address:</strong> <?php echo htmlspecialchars($donor['address']); ?><br>
                                                <strong>Total Donations:</strong> <?php echo $donor['total_donations']; ?><br>
                                                <strong>Last Donation:</strong> <?php echo $donor['last_donation_date'] ? date('M d, Y', strtotime($donor['last_donation_date'])) : 'Never'; ?>
                                            </p>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="donor_id" value="<?php echo $donor['id']; ?>">
                                                <button type="submit" name="view_donor" class="btn btn-outline-primary btn-sm">View Details & History</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])): ?>
                <div class="card">
                    <div class="card-body text-center">
                        <h5>No donors found</h5>
                        <p>No donors match your search criteria. Try different parameters.</p>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <!-- Donor Details and Request Form -->
            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Donor Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Name:</strong> <?php echo htmlspecialchars($selected_donor['name']); ?></p>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($selected_donor['email']); ?></p>
                                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($selected_donor['phone']); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Blood Group:</strong> <?php echo $selected_donor['blood_group']; ?></p>
                                    <p><strong>Address:</strong> <?php echo htmlspecialchars($selected_donor['address']); ?></p>
                                    <p><strong>Member since:</strong> <?php echo date('M Y', strtotime($selected_donor['created_at'])); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Donation History</h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($donor_history)): ?>
                                <p>This donor hasn't made any donations yet.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Location</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($donor_history as $donation): ?>
                                                <tr>
                                                    <td><?php echo date('M d, Y', strtotime($donation['donation_date'])); ?></td>
                                                    <td><?php echo htmlspecialchars($donation['location']); ?></td>
                                                    <td>
                                                        <span class="badge <?php
                                                            if ($donation['status'] === 'completed') echo 'bg-success';
                                                            elseif ($donation['status'] === 'approved') echo 'bg-info';
                                                            elseif ($donation['status'] === 'pending') echo 'bg-warning';
                                                            else echo 'bg-secondary';
                                                        ?> status-badge">
                                                            <?php echo ucfirst($donation['status']); ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Request Blood</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <input type="hidden" name="donor_id" value="<?php echo $selected_donor['id']; ?>">

                                <div class="mb-3">
                                    <label class="form-label">Request Type</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="request_type" id="normal" value="normal" checked>
                                        <label class="form-check-label" for="normal">
                                            Normal Request
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="request_type" id="emergency" value="emergency">
                                        <label class="form-check-label emergency-radio" for="emergency">
                                            Emergency Request
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="request_location" class="form-label">Your Location *</label>
                                    <input type="text" class="form-control" id="request_location" name="request_location" required>
                                </div>

                                <button type="submit" name="request_blood" class="btn btn-primary w-100">Submit Request</button>
                            </form>
                        </div>
                    </div>

                    <div class="mt-3">
                        <a href="request_blood.php" class="btn btn-outline-secondary w-100">Back to Search</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
