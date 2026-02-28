<?php
include '../includes/db.php';
include '../includes/session.php';

// Check if user is logged in and is a receiver
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'receiver') {
    header('Location: ../index.php');
    exit();
}

$results = [];
$search_performed = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blood_group = $_POST['blood_group'];
    $location = trim($_POST['location']);

    $search_performed = true;

    // Search blood stock
    $query = "SELECT blood_group, units_available FROM blood_stock WHERE 1=1";
    $params = [];

    if (!empty($blood_group)) {
        $query .= " AND blood_group = ?";
        $params[] = $blood_group;
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Blood - Smart Blood System</title>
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
        .availability-high {
            color: #28a745;
            font-weight: bold;
        }
        .availability-low {
            color: #ffc107;
            font-weight: bold;
        }
        .availability-empty {
            color: #dc3545;
            font-weight: bold;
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
            <h2>Search Blood Stock</h2>
            <a href="dashboard_receiver.php" class="btn btn-primary">Back to Dashboard</a>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Search Criteria</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="blood_group" class="form-label">Blood Group (Optional)</label>
                            <select class="form-control" id="blood_group" name="blood_group">
                                <option value="">All Blood Groups</option>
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
                            <label for="location" class="form-label">Location/City (Optional)</label>
                            <input type="text" class="form-control" id="location" name="location" placeholder="Enter city or location">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
        </div>

        <?php if ($search_performed): ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Search Results</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($results)): ?>
                        <p class="text-center">No blood stock found matching your criteria.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Blood Group</th>
                                        <th>Units Available</th>
                                        <th>Availability Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($results as $result): ?>
                                        <tr>
                                            <td><?php echo $result['blood_group']; ?></td>
                                            <td><?php echo $result['units_available']; ?></td>
                                            <td>
                                                <?php if ($result['units_available'] > 10): ?>
                                                    <span class="availability-high">High</span>
                                                <?php elseif ($result['units_available'] > 0): ?>
                                                    <span class="availability-low">Low</span>
                                                <?php else: ?>
                                                    <span class="availability-empty">Empty</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($result['units_available'] > 0): ?>
                                                    <a href="request_blood.php?blood_group=<?php echo urlencode($result['blood_group']); ?>" class="btn btn-sm btn-primary">Request</a>
                                                <?php else: ?>
                                                    <span class="text-muted">Not Available</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
