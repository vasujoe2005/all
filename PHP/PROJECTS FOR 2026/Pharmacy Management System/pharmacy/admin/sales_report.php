<?php
require_once '../includes/config.php';
require_once '../includes/auth_session.php';
check_role('admin');

// Date Filter
$start_date = $_GET['start_date'] ?? date('Y-m-01'); // Start of current month
$end_date = $_GET['end_date'] ?? date('Y-m-d'); // Today

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Reports - Pharmacy System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    
    <div class="dashboard-wrapper">
        <?php include '../includes/sidebar.php'; ?>
        
        <main class="main-content fade-in">
            <header class="header">
                <div>
                    <h1>Sales Report</h1>
                    <p class="text-muted">Analyze financial performance</p>
                </div>
            </header>

            <div class="card" style="margin-bottom: 2rem;">
                <form method="GET" style="display: flex; gap: 1rem; align-items: end;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="sales_report.php" class="btn btn-danger" style="background: white; color: var(--danger); border: 1px solid var(--danger);">Reset</a>
                </form>
            </div>

            <?php
            // 1. Total Sales in Range
            $stmt = $pdo->prepare("SELECT SUM(net_amount) as total, COUNT(*) as count FROM invoices WHERE DATE(created_at) BETWEEN :start AND :end");
            $stmt->execute([':start' => $start_date, ':end' => $end_date]);
            $summary = $stmt->fetch();
            $total_revenue = $summary['total'] ?: 0;
            $total_invoices = $summary['count'];

            // 2. Daily Sales Data for Chart
            $stmt = $pdo->prepare("SELECT DATE(created_at) as date, SUM(net_amount) as daily_total 
                                   FROM invoices 
                                   WHERE DATE(created_at) BETWEEN :start AND :end 
                                   GROUP BY DATE(created_at) ORDER BY date ASC");
            $stmt->execute([':start' => $start_date, ':end' => $end_date]);
            $daily_sales = $stmt->fetchAll();

            $chart_labels = [];
            $chart_data = [];
            foreach ($daily_sales as $day) {
                $chart_labels[] = date('M d', strtotime($day['date']));
                $chart_data[] = $day['daily_total'];
            }
            ?>

            <div class="stat-grid">
                <div class="stat-card">
                    <div class="stat-icon text-green">
                        <i class="ri-money-dollar-circle-fill"></i>
                    </div>
                    <div>
                        <h4 style="margin:0;"><?php echo format_currency($total_revenue); ?></h4>
                        <span class="text-muted">Total Revenue</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon text-blue">
                        <i class="ri-file-list-3-fill"></i>
                    </div>
                    <div>
                        <h4 style="margin:0;"><?php echo $total_invoices; ?></h4>
                        <span class="text-muted">Total Invoices</span>
                    </div>
                </div>
            </div>

            <!-- Chart -->
            <div class="card" style="margin-bottom: 2rem;">
                <canvas id="salesChart" height="100"></canvas>
            </div>

            <!-- Detailed Table -->
            <div class="table-container">
                <div style="padding: 1.5rem; border-bottom: 1px solid #f3f4f6;">
                    <h3 style="margin:0; font-size: 1.25rem;">Transaction History</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Invoice ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Method</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->prepare("SELECT i.*, c.name as customer_name, 
                                              (SELECT COUNT(*) FROM invoice_items WHERE invoice_id = i.id) as item_count 
                                              FROM invoices i 
                                              LEFT JOIN customers c ON i.customer_id = c.id 
                                              WHERE DATE(i.created_at) BETWEEN :start AND :end 
                                              ORDER BY i.created_at DESC");
                        $stmt->execute([':start' => $start_date, ':end' => $end_date]);
                        
                        while ($row = $stmt->fetch()) {
                            echo "<tr>";
                            echo "<td>#" . $row['id'] . "</td>";
                            echo "<td>" . date('M d, Y H:i', strtotime($row['created_at'])) . "</td>";
                            echo "<td>" . htmlspecialchars($row['customer_name'] ?? 'Guest') . "</td>";
                             echo "<td>" . $row['item_count'] . "</td>";
                            echo "<td><strong>" . format_currency($row['net_amount']) . "</strong></td>";
                            echo "<td>" . $row['payment_method'] . "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>

    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [{
                    label: 'Sales Revenue (₹)',
                    data: <?php echo json_encode($chart_data); ?>,
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
