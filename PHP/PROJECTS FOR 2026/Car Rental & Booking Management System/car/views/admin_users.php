<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Car Rental & Booking Management System</title>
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
        }

        /* Tables */
        .table { color: white; border-color: rgba(255,255,255,0.1); }
        .table thead th { border-bottom: 2px solid rgba(255,255,255,0.2); color: var(--accent-color); font-weight: 600; }
        .table td { border-color: rgba(255,255,255,0.1); vertical-align: middle; }
        
        /* Badges */
        .role-admin { background: rgba(220, 53, 69, 0.2); color: #dc3545; border: 1px solid #dc3545; }
        .role-customer { background: rgba(40, 167, 69, 0.2); color: #28a745; border: 1px solid #28a745; }
        .status-active { background: rgba(40, 167, 69, 0.2); color: #28a745; border: 1px solid #28a745; }
        .status-blocked { background: rgba(220, 53, 69, 0.2); color: #dc3545; border: 1px solid #dc3545; }
        .badge { padding: 8px 12px; border-radius: 30px; font-weight: 500; }

        .btn-custom {
            background: var(--gradient-1);
            border: none;
            color: white;
            border-radius: 50px;
            padding: 5px 15px;
            font-weight: 600;
        }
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
                        <a class="nav-link" href="index.php?page=admin&section=dashboard"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                        <a class="nav-link" href="index.php?page=admin&section=cars"><i class="fas fa-car me-2"></i>Fleet</a>
                        <a class="nav-link" href="index.php?page=admin&section=bookings"><i class="fas fa-calendar-check me-2"></i>Bookings</a>
                        <a class="nav-link active" href="index.php?page=admin&section=users"><i class="fas fa-users me-2"></i>Users</a>
                        <a class="nav-link" href="index.php?page=admin&section=reports"><i class="fas fa-chart-line me-2"></i>Reports</a>
                    </nav>
                </div>
            </div>

            <div class="col-md-9 col-lg-10">
                <div class="dashboard-card">
                    <h3 class="mb-4">User Management</h3>

                    <?php if(isset($_SESSION['success'])): ?>
                        <div class="alert alert-success bg-transparent border-success text-white mb-4"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                    <?php endif; ?>

                    <?php if(isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger bg-transparent border-danger text-white mb-4"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($users as $user): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($user['name']); ?></div>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                                        <td>
                                            <span class="badge role-<?php echo $user['role']; ?>">
                                                <?php echo ucfirst($user['role']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge status-<?php echo $user['status']; ?>">
                                                <?php echo ucfirst($user['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars(date('M d, Y', strtotime($user['created_at']))); ?></td>
                                        <td>
                                            <?php if($user['role'] != 'admin'): ?>
                                                <form method="POST" action="index.php?page=admin&section=users" style="display: inline;">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <input type="hidden" name="action" value="toggle_status">
                                                    <input type="hidden" name="current_status" value="<?php echo $user['status']; ?>">
                                                    <button type="submit" class="btn btn-sm <?php echo $user['status'] == 'active' ? 'btn-outline-warning' : 'btn-outline-success'; ?>" title="<?php echo $user['status'] == 'active' ? 'Block User' : 'Unblock User'; ?>">
                                                        <i class="fas <?php echo $user['status'] == 'active' ? 'fa-ban' : 'fa-check-circle'; ?>"></i>
                                                    </button>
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
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
