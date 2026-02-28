<?php
include '../includes/db.php';
include '../includes/session.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$message = '';

// Handle request approval/rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $request_id = $_POST['request_id'];
    $action = $_POST['action'];

    if ($action === 'approve') {
        // Get request details
        $stmt = $pdo->prepare("SELECT * FROM requests WHERE id = ?");
        $stmt->execute([$request_id]);
        $request = $stmt->fetch();

        if ($request) {
            // Check if blood is available
            $stmt = $pdo->prepare("SELECT units_available FROM blood_stock WHERE blood_group = ?");
            $stmt->execute([$request['blood_group']]);
            $stock = $stmt->fetch();

            if ($stock && $stock['units_available'] > 0) {
                // Update request status
                $stmt = $pdo->prepare("UPDATE requests SET status = 'approved' WHERE id = ?");
                $stmt->execute([$request_id]);

                // Debit from stock
                $stmt = $pdo->prepare("UPDATE blood_stock SET units_available = units_available - 1 WHERE blood_group = ?");
                $stmt->execute([$request['blood_group']]);

                $message = "Request #$request_id approved successfully.";
            } else {
                $message = "Cannot approve request #$request_id: Insufficient blood stock.";
            }
        }
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE requests SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$request_id]);
        $message = "Request #$request_id rejected.";
    } elseif ($action === 'complete') {
        $stmt = $pdo->prepare("UPDATE requests SET status = 'completed' WHERE id = ?");
        $stmt->execute([$request_id]);
        $message = "Request #$request_id marked as completed.";
    }
}

// Get pending requests with user details
$stmt = $pdo->query("
    SELECT r.*,
           u.name as receiver_name, u.phone as receiver_phone, u.email as receiver_email,
           d.name as donor_name, d.phone as donor_phone, d.email as donor_email
    FROM requests r
    JOIN users u ON r.receiver_id = u.id
    LEFT JOIN users d ON r.donor_id = d.id
    WHERE r.status IN ('pending', 'approved')
    ORDER BY r.priority DESC, r.created_at ASC
");
$pending_requests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approve Requests - Smart Blood System</title>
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
        .emergency-badge {
            background-color: #dc3545;
            color: white;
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
            <h2>Approve Blood Requests</h2>
            <a href="dashboard_admin.php" class="btn btn-primary">Back to Dashboard</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if (empty($pending_requests)): ?>
            <div class="card">
                <div class="card-body text-center">
                    <h5>No pending requests</h5>
                    <p>All requests have been processed.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Pending Requests</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Receiver</th>
                                    <th>Contact</th>
                                    <th>Blood Group</th>
                                    <th>Location</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Requested On</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pending_requests as $request): ?>
                                    <tr>
                                        <td>#<?php echo $request['id']; ?></td>
                                        <td><?php echo htmlspecialchars($request['receiver_name']); ?></td>
                                        <td>
                                            <?php if ($request['donor_id']): ?>
                                                <?php echo htmlspecialchars($request['donor_name']); ?>
                                            <?php else: ?>
                                                <span class="text-muted">Stock Request</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars($request['receiver_phone']); ?><br>
                                            <small><?php echo htmlspecialchars($request['receiver_email']); ?></small><br>
                                            <?php if ($request['donor_id']): ?>
                                                <small><strong>Donor:</strong> <?php echo htmlspecialchars($request['donor_phone']); ?></small>
                                            <?php else: ?>
                                                <small><strong>Source:</strong> Blood Bank Stock</small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $request['blood_group']; ?></td>
                                        <td><?php echo htmlspecialchars($request['location']); ?></td>
                                        <td>
                                            <?php if ($request['request_type'] === 'emergency'): ?>
                                                <span class="badge emergency-badge">Emergency</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Normal</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $request['status'] === 'approved' ? 'bg-success' : 'bg-warning'; ?> status-badge">
                                                <?php echo ucfirst($request['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y H:i', strtotime($request['created_at'])); ?></td>
                                        <td>
                                            <?php if ($request['status'] === 'pending'): ?>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                                    <button type="submit" name="action" value="approve" class="btn btn-sm btn-success">Approve</button>
                                                    <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger">Reject</button>
                                                </form>
                                            <?php elseif ($request['status'] === 'approved'): ?>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                                    <button type="submit" name="action" value="complete" class="btn btn-sm btn-primary">Complete</button>
                                                </form>
                                            <?php endif; ?>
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
