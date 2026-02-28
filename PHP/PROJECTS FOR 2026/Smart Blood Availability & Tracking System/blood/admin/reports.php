<?php
include '../includes/db.php';
include '../includes/session.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

// Get date range (default to last 30 days)
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Daily donations report
$stmt = $pdo->prepare("
    SELECT DATE(donation_date) as date, COUNT(*) as count
    FROM donations
    WHERE donation_date BETWEEN ? AND ? AND status = 'completed'
    GROUP BY DATE(donation_date)
    ORDER BY date DESC
");
$stmt->execute([$start_date, $end_date]);
$daily_donations = $stmt->fetchAll();

// Daily requests report
$stmt = $pdo->prepare("
    SELECT DATE(created_at) as date, COUNT(*) as count
    FROM requests
    WHERE created_at BETWEEN ? AND ?
    GROUP BY DATE(created_at)
    ORDER BY date DESC
");
$stmt->execute([$start_date, $end_date]);
$daily_requests = $stmt->fetchAll();

// Blood type availability report
$stmt = $pdo->query("SELECT blood_group, units_available FROM blood_stock ORDER BY blood_group");
$blood_availability = $stmt->fetchAll();

// Blood type donations by period
$stmt = $pdo->prepare("
    SELECT u.blood_group, COUNT(d.id) as donations
    FROM donations d
    JOIN users u ON d.donor_id = u.id
    WHERE d.donation_date BETWEEN ? AND ? AND d.status = 'completed'
    GROUP BY u.blood_group
    ORDER BY u.blood_group
");
$stmt->execute([$start_date, $end_date]);
$blood_type_donations = $stmt->fetchAll();

// Blood type requests by period
$stmt = $pdo->prepare("
    SELECT blood_group, COUNT(*) as requests
    FROM requests
    WHERE created_at BETWEEN ? AND ?
    GROUP BY blood_group
    ORDER BY blood_group
");
$stmt->execute([$start_date, $end_date]);
$blood_type_requests = $stmt->fetchAll();

// Summary statistics
$total_donations = array_sum(array_column($daily_donations, 'count'));
$total_requests = array_sum(array_column($daily_requests, 'count'));
$total_units = array_sum(array_column($blood_availability, 'units_available'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Smart Blood System</title>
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
        .stats-card {
            text-align: center;
        }
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            color: #dc3545;
        }
        .table th {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">🩸 Smart Blood System - Admin</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard_admin.php">Dashboard</a>
                <a class="nav-link" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Reports & Analytics</h2>
            <a href="dashboard_admin.php" class="btn btn-primary">Back to Dashboard</a>
        </div>

        <!-- Date Range Filter -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Report Period</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo $start_date; ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $end_date; ?>">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">Generate Report</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Summary Statistics -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card stats-card">
                    <div class="card-body">
                        <h6>Total Donations</h6>
                        <div class="stats-number"><?php echo $total_donations; ?></div>
                        <small class="text-muted">In selected period</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stats-card">
                    <div class="card-body">
                        <h6>Total Requests</h6>
                        <div class="stats-number"><?php echo $total_requests; ?></div>
                        <small class="text-muted">In selected period</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stats-card">
                    <div class="card-body">
                        <h6>Current Stock</h6>
                        <div class="stats-number"><?php echo $total_units; ?></div>
                        <small class="text-muted">Total units available</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Daily Donations -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Daily Donations</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($daily_donations)): ?>
                            <p class="text-center text-muted">No donations in the selected period.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Donations</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($daily_donations as $day): ?>
                                            <tr>
                                                <td><?php echo date('M d, Y', strtotime($day['date'])); ?></td>
                                                <td><?php echo $day['count']; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Daily Requests -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Daily Requests</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($daily_requests)): ?>
                            <p class="text-center text-muted">No requests in the selected period.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Requests</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($daily_requests as $day): ?>
                                            <tr>
                                                <td><?php echo date('M d, Y', strtotime($day['date'])); ?></td>
                                                <td><?php echo $day['count']; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Blood Type Donations -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Donations by Blood Type</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($blood_type_donations)): ?>
                            <p class="text-center text-muted">No donations in the selected period.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Blood Type</th>
                                            <th>Donations</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($blood_type_donations as $type): ?>
                                            <tr>
                                                <td><?php echo $type['blood_group']; ?></td>
                                                <td><?php echo $type['donations']; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Blood Type Requests -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Requests by Blood Type</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($blood_type_requests)): ?>
                            <p class="text-center text-muted">No requests in the selected period.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Blood Type</th>
                                            <th>Requests</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($blood_type_requests as $type): ?>
                                            <tr>
                                                <td><?php echo $type['blood_group']; ?></td>
                                                <td><?php echo $type['requests']; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Current Blood Availability -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Current Blood Availability</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Blood Type</th>
                                <th>Units Available</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($blood_availability as $stock): ?>
                                <tr>
                                    <td><?php echo $stock['blood_group']; ?></td>
                                    <td><?php echo $stock['units_available']; ?></td>
                                    <td>
                                        <?php if ($stock['units_available'] > 10): ?>
                                            <span class="badge bg-success">Good Supply</span>
                                        <?php elseif ($stock['units_available'] > 0): ?>
                                            <span class="badge bg-warning">Low Supply</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Out of Stock</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
