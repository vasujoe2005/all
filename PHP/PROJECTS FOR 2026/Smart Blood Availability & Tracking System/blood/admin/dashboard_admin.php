<?php
include '../includes/db.php';
include '../includes/session.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

// Get dashboard statistics
// Total donors
$stmt = $pdo->query("SELECT COUNT(*) as total_donors FROM users WHERE role = 'donor'");
$total_donors = $stmt->fetch()['total_donors'];

// Total receivers
$stmt = $pdo->query("SELECT COUNT(*) as total_receivers FROM users WHERE role = 'receiver'");
$total_receivers = $stmt->fetch()['total_receivers'];

// Total units available
$stmt = $pdo->query("SELECT SUM(units_available) as total_units FROM blood_stock");
$total_units = $stmt->fetch()['total_units'];

// Pending requests
$stmt = $pdo->query("SELECT COUNT(*) as pending_requests FROM requests WHERE status = 'pending'");
$pending_requests = $stmt->fetch()['pending_requests'];

// Recent donations (last 30 days)
$stmt = $pdo->query("SELECT COUNT(*) as recent_donations FROM donations WHERE donation_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) AND status = 'completed'");
$recent_donations = $stmt->fetch()['recent_donations'];

// Recent requests (last 30 days)
$stmt = $pdo->query("SELECT COUNT(*) as recent_requests FROM requests WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)");
$recent_requests = $stmt->fetch()['recent_requests'];

// Blood stock details
$stmt = $pdo->query("SELECT blood_group, units_available FROM blood_stock ORDER BY blood_group");
$blood_stock = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Smart Blood System</title>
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
            font-size: 2.5rem;
            font-weight: bold;
            color: #dc3545;
        }
        .stats-label {
            color: #6c757d;
            font-size: 0.9rem;
        }
        .stock-table th, .stock-table td {
            text-align: center;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">🩸 Smart Blood System - Admin</a>
            <div class="navbar-nav ms-auto">
                <span class="nav-item nav-link">Welcome, Admin</span>
                <a class="nav-link" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="mb-4">Admin Dashboard</h2>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-2">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="stats-number"><?php echo $total_donors; ?></div>
                        <div class="stats-label">Total Donors</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="stats-number"><?php echo $total_receivers; ?></div>
                        <div class="stats-label">Total Receivers</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="stats-number"><?php echo $total_units; ?></div>
                        <div class="stats-label">Units Available</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="stats-number"><?php echo $pending_requests; ?></div>
                        <div class="stats-label">Pending Requests</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="stats-number"><?php echo $recent_donations; ?></div>
                        <div class="stats-label">Donations (30d)</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="stats-number"><?php echo $recent_requests; ?></div>
                        <div class="stats-label">Requests (30d)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blood Stock Table -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Current Blood Stock</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped stock-table">
                            <thead>
                                <tr>
                                    <th>Blood Group</th>
                                    <th>Units Available</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($blood_stock as $stock): ?>
                                    <tr>
                                        <td><?php echo $stock['blood_group']; ?></td>
                                        <td><?php echo $stock['units_available']; ?></td>
                                        <td>
                                            <?php if ($stock['units_available'] > 10): ?>
                                                <span class="badge bg-success">Good</span>
                                            <?php elseif ($stock['units_available'] > 0): ?>
                                                <span class="badge bg-warning">Low</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Empty</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <a href="manage_stock.php" class="btn btn-primary btn-lg w-100">
                                    Manage Stock
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="manage_users.php" class="btn btn-outline-primary btn-lg w-100">
                                    Manage Users
                                </a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <a href="approve_requests.php" class="btn btn-outline-secondary btn-lg w-100">
                                    Approve Requests
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="approve_donations.php" class="btn btn-outline-success btn-lg w-100">
                                    Approve Donations
                                </a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <a href="reports.php" class="btn btn-outline-info btn-lg w-100">
                                    View Reports
                                </a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <a href="../logout.php" class="btn btn-outline-danger btn-lg w-100">
                                    Logout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
