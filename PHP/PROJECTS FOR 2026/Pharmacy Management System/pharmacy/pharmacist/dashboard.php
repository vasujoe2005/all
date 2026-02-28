<?php
require_once '../includes/config.php';
require_once '../includes/auth_session.php';
// Pharmacist or Admin can access
if ($_SESSION['role'] != 'pharmacist' && $_SESSION['role'] != 'admin') {
    header("Location: ../login.php"); 
    exit;
}

// Sales today for this user
$stmt = $pdo->prepare("SELECT SUM(total_amount) FROM invoices WHERE user_id = :uid AND DATE(created_at) = CURDATE()");
$stmt->execute([':uid' => $_SESSION['user_id']]);
$my_sales = $stmt->fetchColumn() ?: 0.00;

// Total invoices today
$stmt = $pdo->prepare("SELECT COUNT(*) FROM invoices WHERE user_id = :uid AND DATE(created_at) = CURDATE()");
$stmt->execute([':uid' => $_SESSION['user_id']]);
$invoice_count = $stmt->fetchColumn();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacist Dashboard - Pharmacy System</title>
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
                    <h1>Pharmacist Dashboard</h1>
                    <p class="text-muted">Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>! Ready to serve?</p>
                </div>
                <div>
                     <a href="billing.php" class="btn btn-primary">
                        <i class="ri-shopping-cart-2-line"></i> New Bill
                    </a>
                </div>
            </header>

            <div class="stat-grid">
                <!-- My Sales Today -->
                <div class="stat-card">
                    <div class="stat-icon text-green">
                        <i class="ri-money-dollar-box-line"></i>
                    </div>
                    <div>
                        <h4 style="margin:0;"><?php echo format_currency($my_sales); ?></h4>
                        <span class="text-muted" style="font-size: 0.875rem;">Your Sales Today</span>
                    </div>
                </div>

                <!-- Invoices Count -->
                <div class="stat-card">
                    <div class="stat-icon text-blue">
                        <i class="ri-file-list-3-line"></i>
                    </div>
                    <div>
                        <h4 style="margin:0;"><?php echo $invoice_count; ?></h4>
                        <span class="text-muted" style="font-size: 0.875rem;">Invoices Generated</span>
                    </div>
                </div>
            </div>

            <!-- Recent Invoices Table -->
            <div class="table-container">
                    <div style="padding: 1.5rem; border-bottom: 1px solid #f3f4f6;">
                        <h3 style="margin:0; font-size: 1.25rem;">Your Recent Transactions</h3>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->prepare("SELECT i.id, i.total_amount, i.created_at, c.name as customer_name 
                                                 FROM invoices i 
                                                 LEFT JOIN customers c ON i.customer_id = c.id 
                                                 WHERE i.user_id = :uid
                                                 ORDER BY i.created_at DESC LIMIT 10");
                            $stmt->execute([':uid' => $_SESSION['user_id']]);
                            while ($row = $stmt->fetch()) {
                                echo "<tr>";
                                echo "<td>#" . $row['id'] . "</td>";
                                echo "<td>" . ($row['customer_name'] ?? 'Walk-in') . "</td>";
                                echo "<td>" . format_currency($row['total_amount']) . "</td>";
                                echo "<td>" . date('M j, H:i', strtotime($row['created_at'])) . "</td>";
                                echo "<td><a href='../print_invoice.php?id=".$row['id']."' target='_blank' class='btn btn-primary' style='padding:0.25rem 0.5rem; font-size: 0.8rem;'>Print</a></td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

        </main>
    </div>

</body>
</html>
