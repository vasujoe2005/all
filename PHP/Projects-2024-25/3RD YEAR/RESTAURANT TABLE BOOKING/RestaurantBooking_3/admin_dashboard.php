<?php
session_start();
require_once 'config/database.php';

// Handle cancellation requests
if (isset($_POST['cancel_reservation']) && isset($_POST['reservation_id'])) {
    $reservation_id = $_POST['reservation_id'];
    
    try {
        $pdo->beginTransaction();
        
        // Get table_id from reservation before deleting
        $stmt = $pdo->prepare("SELECT table_id FROM reservations WHERE id = ?");
        $stmt->execute([$reservation_id]);
        $table_id = $stmt->fetchColumn();
        
        // Delete the reservation
        $stmt = $pdo->prepare("DELETE FROM reservations WHERE id = ?");
        $stmt->execute([$reservation_id]);
        
        // Update table status back to available
        $stmt = $pdo->prepare("UPDATE tables SET status = 'available' WHERE id = ?");
        $stmt->execute([$table_id]);
        
        $pdo->commit();
        $_SESSION['admin_message'] = 'Reservation successfully cancelled.';
        $_SESSION['admin_message_type'] = 'success';
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['admin_message'] = 'Error cancelling reservation: ' . $e->getMessage();
        $_SESSION['admin_message_type'] = 'danger';
    }
    
    // Redirect to refresh the page and prevent form resubmission
    header('Location: admin_dashboard.php');
    exit();
}

// Get current date in Y-m-d format
$current_date = date('Y-m-d');

// Get active tab from query parameter (default to 'all')
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'all';

// Function to fetch reservations based on date constraint
function getReservations($pdo, $date_constraint) {
    $sql = "
        SELECT r.id, r.reservation_date, r.reservation_time, r.status,
               c.name, c.email, c.phone, c.aadhar_number,
               t.table_number, t.capacity
        FROM reservations r
        JOIN customers c ON r.customer_id = c.id
        JOIN tables t ON r.table_id = t.id
        WHERE $date_constraint
        ORDER BY r.reservation_date, r.reservation_time
    ";
    
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get all reservations
$all_reservations = getReservations($pdo, "1"); // Fetch all reservations

// Get future reservations (today and onwards)
$future_reservations = getReservations(
    $pdo, 
    "r.reservation_date >= '$current_date'"
);

// Get all customer data
$stmt = $pdo->query("
    SELECT c.id, c.name, c.email, c.phone, c.aadhar_number,
           COUNT(r.id) as total_reservations,
           MAX(r.reservation_date) as last_reservation_date
    FROM customers c
    LEFT JOIN reservations r ON c.id = r.customer_id
    GROUP BY c.id
    ORDER BY c.name
");
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Luxury Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f5f5f5;
            padding-top: 20px;
            padding-bottom: 20px;
        }
        .admin-container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .table th {
            background-color: #f8f9fa;
        }
        .action-buttons {
            white-space: nowrap;
        }
        .nav-tabs {
            margin-bottom: 20px;
        }
        .tab-content {
            padding-top: 10px;
        }
        .badge-future {
            background-color: #28a745;
            color: white;
        }
        .badge-past {
            background-color: #6c757d;
            color: white;
        }
        .badge-today {
            background-color: #007bff;
            color: white;
        }
        .reservation-date {
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="admin-container">
            <div class="admin-header">
                <h2>Admin Dashboard</h2>
                <div>
                    <a href="admin_logout.php" class="btn btn-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
            
            <?php if (isset($_SESSION['admin_message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['admin_message_type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['admin_message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php 
                    unset($_SESSION['admin_message']);
                    unset($_SESSION['admin_message_type']);
                ?>
            <?php endif; ?>
            
            <ul class="nav nav-tabs" id="adminTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?php echo $active_tab === 'all' ? 'active' : ''; ?>" 
                            id="all-tab" data-bs-toggle="tab" data-bs-target="#all" 
                            type="button" role="tab" aria-selected="<?php echo $active_tab === 'all' ? 'true' : 'false'; ?>">
                        All Bookings <span class="badge bg-primary"><?php echo count($all_reservations); ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?php echo $active_tab === 'future' ? 'active' : ''; ?>" 
                            id="future-tab" data-bs-toggle="tab" data-bs-target="#future" 
                            type="button" role="tab" aria-selected="<?php echo $active_tab === 'future' ? 'true' : 'false'; ?>">
                        Cancel Bookings <span class="badge bg-secondary"><?php echo count($future_reservations); ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?php echo $active_tab === 'customers' ? 'active' : ''; ?>" 
                            id="customers-tab" data-bs-toggle="tab" data-bs-target="#customers" 
                            type="button" role="tab" aria-selected="<?php echo $active_tab === 'customers' ? 'true' : 'false'; ?>">
                        Customer Database <span class="badge bg-info"><?php echo count($customers); ?></span>
                    </button>
                </li>
            </ul>
            
            <div class="tab-content" id="adminTabsContent">
                <!-- All Bookings Tab -->
                <div class="tab-pane fade <?php echo $active_tab === 'all' ? 'show active' : ''; ?>" id="all" role="tabpanel">
                    <?php if (empty($all_reservations)): ?>
                        <div class="alert alert-info">No bookings found.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Table</th>
                                        <th>Customer Name</th>
                                        <th>Contact</th>
                                        <th>Aadhar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($all_reservations as $reservation): ?>
                                        <tr>
                                            <td class="reservation-date">
                                                <?php echo date('d M Y', strtotime($reservation['reservation_date'])); ?>
                                            </td>
                                            <td><?php echo date('h:i A', strtotime($reservation['reservation_time'])); ?></td>
                                            <td>Table <?php echo htmlspecialchars($reservation['table_number']); ?> (<?php echo $reservation['capacity']; ?>)</td>
                                            <td><?php echo htmlspecialchars($reservation['name']); ?></td>
                                            <td>
                                                <small>
                                                    <div><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($reservation['phone']); ?></div>
                                                    <div><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($reservation['email']); ?></div>
                                                </small>
                                            </td>
                                            <td><?php echo htmlspecialchars($reservation['aadhar_number']); ?></td>
                                            
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Future Bookings Tab -->
                <div class="tab-pane fade <?php echo $active_tab === 'future' ? 'show active' : ''; ?>" id="future" role="tabpanel">
                    <?php if (empty($future_reservations)): ?>
                        <div class="alert alert-info">No future bookings found.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Table</th>
                                        <th>Customer Name</th>
                                        <th>Contact</th>
                                        <th>Aadhar</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($future_reservations as $reservation): ?>
                                        <tr>
                                            <td class="reservation-date">
                                                <?php echo date('d M Y', strtotime($reservation['reservation_date'])); ?>
                                            </td>
                                            <td><?php echo date('h:i A', strtotime($reservation['reservation_time'])); ?></td>
                                            <td>Table <?php echo htmlspecialchars($reservation['table_number']); ?> (<?php echo $reservation['capacity']; ?>)</td>
                                            <td><?php echo htmlspecialchars($reservation['name']); ?></td>
                                            <td>
                                                <small>
                                                    <div><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($reservation['phone']); ?></div>
                                                    <div><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($reservation['email']); ?></div>
                                                </small>
                                            </td>
                                            <td><?php echo htmlspecialchars($reservation['aadhar_number']); ?></td>
                                            <td class="action-buttons">
                                                <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this reservation?');">
                                                    <input type="hidden" name="reservation_id" value="<?php echo $reservation['id']; ?>">
                                                    <button type="submit" name="cancel_reservation" class="btn btn-danger btn-sm">
                                                        <i class="bi bi-x-circle"></i> Cancel
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Customers Database Tab -->
                <div class="tab-pane fade <?php echo $active_tab === 'customers' ? 'show active' : ''; ?>" id="customers" role="tabpanel">
                    <?php if (empty($customers)): ?>
                        <div class="alert alert-info">No customers found in the database.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Aadhar Number</th>
                                        <th>Last Booking</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($customers as $customer): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($customer['name']); ?></td>
                                            <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                            <td><?php echo htmlspecialchars($customer['phone']); ?></td>
                                            <td><?php echo htmlspecialchars($customer['aadhar_number']); ?></td>
                                            
                                            <td>
                                                <?php 
                                                    if ($customer['last_reservation_date']) {
                                                        echo date('d M Y', strtotime($customer['last_reservation_date']));
                                                    } else {
                                                        echo 'No bookings';
                                                    }
                                                ?>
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>