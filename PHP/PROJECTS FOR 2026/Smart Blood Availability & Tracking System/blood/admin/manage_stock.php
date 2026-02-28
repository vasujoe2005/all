<?php
include '../includes/db.php';
include '../includes/session.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$message = '';

// Handle donation completion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete_donation'])) {
    $donation_id = $_POST['donation_id'];

    // Get donation details
    $stmt = $pdo->prepare("SELECT d.*, u.blood_group FROM donations d JOIN users u ON d.donor_id = u.id WHERE d.id = ?");
    $stmt->execute([$donation_id]);
    $donation = $stmt->fetch();

    if ($donation && $donation['status'] === 'approved') {
        // Update donation status
        $stmt = $pdo->prepare("UPDATE donations SET status = 'completed' WHERE id = ?");
        $stmt->execute([$donation_id]);

        // Add to blood stock
        $stmt = $pdo->prepare("UPDATE blood_stock SET units_available = units_available + 1 WHERE blood_group = ?");
        $stmt->execute([$donation['blood_group']]);

        $message = "Donation #$donation_id completed successfully. Blood stock updated.";
    } else {
        $message = "Invalid donation or already completed.";
    }
}

// Handle manual stock adjustment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['adjust_stock'])) {
    $blood_group = $_POST['blood_group'];
    $adjustment = (int)$_POST['adjustment'];

    if ($adjustment !== 0) {
        $stmt = $pdo->prepare("UPDATE blood_stock SET units_available = GREATEST(0, units_available + ?) WHERE blood_group = ?");
        $stmt->execute([$adjustment, $blood_group]);

        $action = $adjustment > 0 ? 'added' : 'removed';
        $message = "Stock adjusted: $adjustment unit(s) $action for $blood_group.";
    } else {
        $message = "No adjustment made.";
    }
}

// Get current blood stock
$stmt = $pdo->query("SELECT * FROM blood_stock ORDER BY blood_group");
$blood_stock = $stmt->fetchAll();

// Get approved donations ready for completion
$stmt = $pdo->query("
    SELECT d.*, u.name as donor_name, u.blood_group, u.phone
    FROM donations d
    JOIN users u ON d.donor_id = u.id
    WHERE d.status = 'approved'
    ORDER BY d.created_at ASC
");
$approved_donations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blood Stock - Smart Blood System</title>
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
        .stock-high {
            color: #28a745;
            font-weight: bold;
        }
        .stock-low {
            color: #ffc107;
            font-weight: bold;
        }
        .stock-empty {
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
            <a class="navbar-brand" href="#">🩸 Smart Blood System - Admin</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard_admin.php">Dashboard</a>
                <a class="nav-link" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Blood Stock</h2>
            <a href="dashboard_admin.php" class="btn btn-primary">Back to Dashboard</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- Current Blood Stock -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Current Blood Stock</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($blood_stock as $stock): ?>
                        <div class="col-md-3 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $stock['blood_group']; ?></h5>
                                    <h3 class="<?php
                                        if ($stock['units_available'] > 10) echo 'stock-high';
                                        elseif ($stock['units_available'] > 0) echo 'stock-low';
                                        else echo 'stock-empty';
                                    ?>">
                                        <?php echo $stock['units_available']; ?>
                                    </h3>
                                    <p class="card-text">Units Available</p>

                                    <!-- Manual Adjustment Form -->
                                    <form method="POST" class="mt-2">
                                        <input type="hidden" name="blood_group" value="<?php echo $stock['blood_group']; ?>">
                                        <div class="input-group input-group-sm">
                                            <input type="number" class="form-control" name="adjustment" placeholder="± units" required>
                                            <button type="submit" name="adjust_stock" class="btn btn-outline-primary btn-sm">Adjust</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Approved Donations -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Approved Donations Ready for Completion</h5>
            </div>
            <div class="card-body">
                <?php if (empty($approved_donations)): ?>
                    <p class="text-center">No approved donations ready for completion.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Donor</th>
                                    <th>Contact</th>
                                    <th>Blood Group</th>
                                    <th>Donation Date</th>
                                    <th>Location</th>
                                    <th>Requested On</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($approved_donations as $donation): ?>
                                    <tr>
                                        <td>#<?php echo $donation['id']; ?></td>
                                        <td><?php echo htmlspecialchars($donation['donor_name']); ?></td>
                                        <td><?php echo htmlspecialchars($donation['phone']); ?></td>
                                        <td><?php echo $donation['blood_group']; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($donation['donation_date'])); ?></td>
                                        <td><?php echo htmlspecialchars($donation['location']); ?></td>
                                        <td><?php echo date('M d, Y H:i', strtotime($donation['created_at'])); ?></td>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="donation_id" value="<?php echo $donation['id']; ?>">
                                                <button type="submit" name="complete_donation" class="btn btn-sm btn-success">Complete & Add to Stock</button>
                                            </form>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
