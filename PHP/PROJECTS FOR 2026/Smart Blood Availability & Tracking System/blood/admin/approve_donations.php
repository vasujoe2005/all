<?php
include '../includes/db.php';
include '../includes/session.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$message = '';

// Handle donation approval/rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $donation_id = $_POST['donation_id'];
    $action = $_POST['action'];

    if ($action === 'approve') {
        // Get donation details
        $stmt = $pdo->prepare("SELECT d.*, u.blood_group FROM donations d JOIN users u ON d.donor_id = u.id WHERE d.id = ?");
        $stmt->execute([$donation_id]);
        $donation = $stmt->fetch();

        if ($donation) {
            // Update donation status to completed
            $stmt = $pdo->prepare("UPDATE donations SET status = 'completed' WHERE id = ?");
            $stmt->execute([$donation_id]);

            // Add to blood stock
            $stmt = $pdo->prepare("UPDATE blood_stock SET units_available = units_available + 1 WHERE blood_group = ?");
            $stmt->execute([$donation['blood_group']]);

            $message = "Donation #$donation_id completed successfully. Blood stock updated.";
        } else {
            $message = "Invalid donation.";
        }
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE donations SET status = 'cancelled' WHERE id = ?");
        if ($stmt->execute([$donation_id])) {
            $message = "Donation #$donation_id cancelled.";
        } else {
            $message = "Failed to cancel donation.";
        }
    }
}

// Get pending donations with user details
$stmt = $pdo->query("
    SELECT d.*, u.name as donor_name, u.phone, u.email, u.blood_group
    FROM donations d
    JOIN users u ON d.donor_id = u.id
    WHERE d.status = 'pending'
    ORDER BY d.created_at ASC
");
$pending_donations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approve Donations - Smart Blood System</title>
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
            <h2>Approve Donation Requests</h2>
            <a href="dashboard_admin.php" class="btn btn-primary">Back to Dashboard</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if (empty($pending_donations)): ?>
            <div class="card">
                <div class="card-body text-center">
                    <h5>No pending donations</h5>
                    <p>All donation requests have been processed.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Pending Donation Requests</h5>
                </div>
                <div class="card-body">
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
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pending_donations as $donation): ?>
                                    <tr>
                                        <td>#<?php echo $donation['id']; ?></td>
                                        <td><?php echo htmlspecialchars($donation['donor_name']); ?></td>
                                        <td>
                                            <?php echo htmlspecialchars($donation['phone']); ?><br>
                                            <small><?php echo htmlspecialchars($donation['email']); ?></small>
                                        </td>
                                        <td><?php echo $donation['blood_group']; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($donation['donation_date'])); ?></td>
                                        <td><?php echo htmlspecialchars($donation['location']); ?></td>
                                        <td><?php echo date('M d, Y H:i', strtotime($donation['created_at'])); ?></td>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="donation_id" value="<?php echo $donation['id']; ?>">
                                                <button type="submit" name="action" value="approve" class="btn btn-sm btn-success">Approve</button>
                                                <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger">Reject</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
