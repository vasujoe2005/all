<?php
require_once '../includes/config.php';
require_once '../includes/auth_session.php';
check_role('admin');

// Fetch Stats
// 1. Total Medicines
$stmt = $pdo->query("SELECT COUNT(*) FROM medicines");
$total_medicines = $stmt->fetchColumn();

// 2. Out of Stock
$stmt = $pdo->query("SELECT COUNT(*) FROM medicines WHERE quantity = 0");
$out_of_stock = $stmt->fetchColumn();

// 3. Expired (or expiring soon? let's do expired today or before)
$stmt = $pdo->query("SELECT COUNT(*) FROM medicines WHERE expiry_date <= CURDATE()");
$expired_count = $stmt->fetchColumn();

// 4. Total Sales Today
$stmt = $pdo->query("SELECT SUM(total_amount) FROM invoices WHERE DATE(created_at) = CURDATE()");
$sales_today = $stmt->fetchColumn() ?: 0.00;

// 5. Total Sales Overall (Optional, let's substitute for customer count)
$stmt = $pdo->query("SELECT COUNT(*) FROM customers");
$total_customers = $stmt->fetchColumn();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pharmacy System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    
    <div class="dashboard-wrapper">
        <?php include '../includes/sidebar.php'; ?>
        
        <main class="main-content fade-in">
            <header class="header">
                <div>
                    <h1>Dashboard</h1>
                    <p class="text-muted">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
                </div>
                
            </header>

            <div class="stat-grid">
                <!-- Sales Today -->
                <div class="stat-card">
                    <div class="stat-icon text-green">
                        <i class="ri-money-dollar-circle-line"></i>
                    </div>
                    <div>
                        <h4 style="margin:0;"><?php echo format_currency($sales_today); ?></h4>
                        <span class="text-muted" style="font-size: 0.875rem;">Sales Today</span>
                    </div>
                </div>

                <!-- Total Medicines -->
                <div class="stat-card">
                    <div class="stat-icon text-blue">
                        <i class="ri-capsule-line"></i>
                    </div>
                    <div>
                        <h4 style="margin:0;"><?php echo $total_medicines; ?></h4>
                        <span class="text-muted" style="font-size: 0.875rem;">Total Medicines</span>
                    </div>
                </div>

                <!-- Out of Stock -->
                <div class="stat-card">
                    <div class="stat-icon text-orange">
                        <i class="ri-alarm-warning-line"></i>
                    </div>
                    <div>
                        <h4 style="margin:0;"><?php echo $out_of_stock; ?></h4>
                        <span class="text-muted" style="font-size: 0.875rem;">Out of Stock</span>
                    </div>
                </div>

                <!-- Expired -->
                <div class="stat-card">
                    <div class="stat-icon text-purple">
                        <i class="ri-calendar-close-line"></i>
                    </div>
                    <div>
                        <h4 style="margin:0;"><?php echo $expired_count; ?></h4>
                        <span class="text-muted" style="font-size: 0.875rem;">Expired Items</span>
                    </div>
                </div>
            </div>

            <!-- Recent Sales or Low Stock Alert Section -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
                
                <!-- Recent Sales Table -->
                <div class="table-container">
                    <div style="padding: 1.5rem; border-bottom: 1px solid #f3f4f6;">
                        <h3 style="margin:0; font-size: 1.25rem;">Recent Invoices</h3>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->query("SELECT i.id, i.total_amount, i.created_at, c.name as customer_name 
                                                 FROM invoices i 
                                                 LEFT JOIN customers c ON i.customer_id = c.id 
                                                 ORDER BY i.created_at DESC LIMIT 5");
                            while ($row = $stmt->fetch()) {
                                echo "<tr>";
                                echo "<td>#" . $row['id'] . "</td>";
                                echo "<td>" . ($row['customer_name'] ?? 'Walk-in') . "</td>";
                                echo "<td>" . format_currency($row['total_amount']) . "</td>";
                                echo "<td>" . date('M j, Y', strtotime($row['created_at'])) . "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- Expiring Soon / Low Stock -->
                <div class="table-container">
                    <div style="padding: 1.5rem; border-bottom: 1px solid #f3f4f6;">
                        <h3 style="margin:0; font-size: 1.25rem;">Low Stock</h3>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Medicine</th>
                                <th>Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->query("SELECT name, quantity FROM medicines WHERE quantity < 10 ORDER BY quantity ASC LIMIT 5");
                            while ($row = $stmt->fetch()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                echo "<td><span class='badge badge-warning'>" . $row['quantity'] . "</span></td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>

        </main>
    </div>

</body>
</html>
