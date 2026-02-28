<?php
include '../includes/db.php';
include '../includes/session.php';

// Check if user is logged in and is a receiver
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'receiver') {
    header('Location: ../index.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user's received history (completed requests)
$stmt = $pdo->prepare("SELECT * FROM requests WHERE receiver_id = ? AND status = 'completed' ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$received_history = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Received History - Smart Blood System</title>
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
            <h2>Received Blood History</h2>
            <a href="dashboard_receiver.php" class="btn btn-primary">Back to Dashboard</a>
        </div>

        <?php if (empty($received_history)): ?>
            <div class="card">
                <div class="card-body text-center">
                    <h5>No received blood history found</h5>
                    <p>You haven't received any blood yet. <a href="search_blood.php">Search for available blood</a></p>
                </div>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Your Received Blood Records</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Request ID</th>
                                    <th>Blood Group</th>
                                    <th>Location</th>
                                    <th>Type</th>
                                    <th>Received On</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($received_history as $record): ?>
                                    <tr>
                                        <td>#<?php echo $record['id']; ?></td>
                                        <td><?php echo $record['blood_group']; ?></td>
                                        <td><?php echo htmlspecialchars($record['location']); ?></td>
                                        <td>
                                            <?php if ($record['request_type'] === 'emergency'): ?>
                                                <span class="badge bg-danger">Emergency</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Normal</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('M d, Y H:i', strtotime($record['created_at'])); ?></td>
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
