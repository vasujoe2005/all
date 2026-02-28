<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Car Rental & Booking Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --accent-color: #4895ef;
            --gradient-1: linear-gradient(135deg, #4361ee 0%, #4cc9f0 100%);
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: 1px solid rgba(255, 255, 255, 0.2);
            --glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(to right, #24243e, #302b63, #0f0c29);
            min-height: 100vh;
            color: white;
        }

        .navbar { padding: 20px 0; background: transparent !important; }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .nav-link { color: rgba(255, 255, 255, 0.8) !important; font-weight: 500; }
        .nav-link:hover { color: white !important; }

        .sidebar {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: var(--glass-border);
            border-radius: 20px;
            padding: 20px;
            min-height: calc(100vh - 100px);
            box-shadow: var(--glass-shadow);
        }
        .sidebar .nav-link {
            padding: 12px 20px;
            margin-bottom: 10px;
            border-radius: 15px;
            transition: all 0.3s;
        }
        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            background: linear-gradient(90deg, rgba(67, 97, 238, 0.3), transparent);
            color: white !important;
            border-left: 3px solid var(--accent-color);
        }

        .dashboard-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: var(--glass-border);
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--glass-shadow);
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            border: var(--glass-border);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
            transition: transform 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); background: rgba(255, 255, 255, 0.1); }
        .stat-number { font-size: 2.5rem; font-weight: 700; background: var(--gradient-1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .stat-label { color: rgba(255,255,255,0.7); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; }

        /* Tables */
        .table { color: white; border-color: rgba(255,255,255,0.1); }
        .table thead th { border-bottom: 2px solid rgba(255,255,255,0.2); color: var(--accent-color); font-weight: 600; }
        .table td { border-color: rgba(255,255,255,0.1); vertical-align: middle; }
        
        /* Badges */
        .bg-success { background: rgba(40, 167, 69, 0.2) !important; color: #28a745; border: 1px solid #28a745; }
        .bg-warning { background: rgba(255, 193, 7, 0.2) !important; color: #ffc107; border: 1px solid #ffc107; }
        .bg-secondary { background: rgba(108, 117, 125, 0.2) !important; color: #adb5bd; border: 1px solid #adb5bd; }
        .badge { padding: 8px 12px; border-radius: 30px; font-weight: 500; }

        h2, h3, h4, h5 { font-weight: 700; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent">
        <div class="container-fluid px-5">
            <a class="navbar-brand" href="index.php"><i class="fas fa-user-shield me-2"></i>Admin Portal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i>View Site</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=logout"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-5 mt-4">
        <div class="row">
            <div class="col-md-3 col-lg-2">
                <div class="sidebar">
                    <h5 class="mb-4 text-center text-white-50">Menu</h5>
                    <nav class="nav flex-column">
                        <a class="nav-link active" href="index.php?page=admin&section=dashboard"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                        <a class="nav-link" href="index.php?page=admin&section=cars"><i class="fas fa-car me-2"></i>Fleet</a>
                        <a class="nav-link" href="index.php?page=admin&section=bookings"><i class="fas fa-calendar-check me-2"></i>Bookings</a>
                        <a class="nav-link" href="index.php?page=admin&section=users"><i class="fas fa-users me-2"></i>Users</a>
                        <a class="nav-link" href="index.php?page=admin&section=reports"><i class="fas fa-chart-line me-2"></i>Reports</a>
                    </nav>
                </div>
            </div>

            <div class="col-md-9 col-lg-10">
                <h2 class="mb-4">Dashboard Overview</h2>

                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-label">Total Cars</div>
                            <div class="stat-number"><?php echo $stats['total_cars']; ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-label">Active Bookings</div>
                            <div class="stat-number"><?php echo $stats['active_bookings']; ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-label">Completed</div>
                            <div class="stat-number"><?php echo $stats['completed_bookings']; ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-label">Revenue</div>
                            <div class="stat-number">₹<?php echo number_format($stats['revenue'], 2); ?></div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h4 class="mb-4">Recent Bookings</h4>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Car</th>
                                    <th>Dates</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_bookings as $booking): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['car_details']); ?></td>
                                        <td>
                                            <div style="font-size: 0.9em;"><?php echo htmlspecialchars($booking['start_date']); ?></div>
                                            <div style="font-size: 0.9em; color: rgba(255,255,255,0.5);">to <?php echo htmlspecialchars($booking['end_date']); ?></div>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo $booking['status'] == 'confirmed' ? 'success' : ($booking['status'] == 'pending' ? 'warning' : 'secondary'); ?>">
                                                <?php echo ucfirst($booking['status']); ?>
                                            </span>
                                        </td>
                                        <td class="fw-bold">₹<?php echo htmlspecialchars($booking['total_price']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 text-end">
                        <a href="index.php?page=admin&section=bookings" class="btn btn-sm btn-outline-light">View All Bookings <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
