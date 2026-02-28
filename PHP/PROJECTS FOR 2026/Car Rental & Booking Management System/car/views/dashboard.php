<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Car Rental & Booking Management System</title>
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

        .navbar { padding: 20px 0; }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .nav-link { color: rgba(255, 255, 255, 0.8) !important; font-weight: 500; margin-left: 20px; }
        .nav-link:hover { color: white !important; }

        .dashboard-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: var(--glass-border);
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--glass-shadow);
            margin-bottom: 30px;
            height: 100%;
        }

        h3, h4 { font-weight: 700; margin-bottom: 20px; }

        /* Table Styling */
        .table { color: white; border-color: rgba(255,255,255,0.1); }
        .table thead th { border-bottom: 2px solid rgba(255,255,255,0.2); color: var(--accent-color); font-weight: 600; }
        .table td { border-color: rgba(255,255,255,0.1); vertical-align: middle; }
        
        /* Badges */
        .status-pending { background: rgba(255, 193, 7, 0.2); color: #ffc107; border: 1px solid #ffc107; }
        .status-confirmed { background: rgba(40, 167, 69, 0.2); color: #28a745; border: 1px solid #28a745; }
        .status-completed { background: rgba(23, 162, 184, 0.2); color: #17a2b8; border: 1px solid #17a2b8; }
        .status-cancelled { background: rgba(220, 53, 69, 0.2); color: #dc3545; border: 1px solid #dc3545; }

        .btn-action {
            border-radius: 50px;
            padding: 5px 15px;
            font-size: 0.85rem;
            margin-left: 5px;
        }
        
        .btn-custom {
            background: var(--gradient-1);
            border: none;
            color: white;
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 600;
        }
        .btn-custom:hover { transform: translateY(-2px); color: white; }
        
        .btn-outline-custom {
            background: transparent;
            border: 2px solid var(--accent-color);
            color: white;
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 600;
        }
        .btn-outline-custom:hover { background: var(--accent-color); color: white; }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .info-label { color: rgba(255,255,255,0.6); }
        .info-value { font-weight: 500; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-car-side me-2"></i>Car Rental & Booking Management System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=cars">Browse Fleet</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php?page=dashboard">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=logout">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="mb-4">Welcome back, <span style="color: var(--accent-color)"><?php echo htmlspecialchars($_SESSION['name']); ?></span></h2>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success bg-transparent text-white border-success mb-4"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger bg-transparent text-white border-danger mb-4"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-8">
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">My Bookings</h4>
                        <a href="index.php?page=cars" class="btn btn-sm btn-custom">New Booking</a>
                    </div>
                    
                    <?php if(count($bookings) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Car</th>
                                        <th>Dates</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($bookings as $booking): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold"><?php echo htmlspecialchars($booking['car_details']); ?></div>
                                            </td>
                                            <td>
                                                <small class="text-white-50 d-block">Pickup: <?php echo $booking['start_date']; ?></small>
                                                <small class="text-white-50">Return: <?php echo $booking['end_date']; ?></small>
                                            </td>
                                            <td class="fw-bold">₹<?php echo htmlspecialchars($booking['total_price']); ?></td>
                                            <td>
                                                <span class="badge rounded-pill status-<?php echo $booking['status']; ?>">
                                                    <?php echo ucfirst($booking['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if($booking['status'] == 'pending' && strtotime($booking['start_date']) > time()): ?>
                                                    <a href="index.php?page=booking_cancel&id=<?php echo $booking['id']; ?>" class="btn btn-outline-danger btn-action" onclick="return confirm('Are you sure you want to cancel this booking?')"><i class="fas fa-times"></i></a>
                                                <?php endif; ?>
                                                <a href="index.php?page=receipt&id=<?php echo $booking['id']; ?>" class="btn btn-outline-light btn-action" target="_blank" title="View Receipt"><i class="fas fa-file-invoice"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-times fa-3x text-white-50 mb-3"></i>
                            <p class="text-white-50">You haven't made any bookings yet.</p>
                            <a href="index.php?page=cars" class="btn btn-custom mt-2">Find a Car</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dashboard-card">
                    <h4>Profile Info</h4>
                    <div class="text-center mb-4">
                        <div class="bg-white bg-opacity-10 rounded-circle mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-user fa-2x text-white"></i>
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Name</span>
                        <span class="info-value"><?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    </div>
                    <div class="info-row border-0">
                        <span class="info-label">Email</span>
                        <span class="info-value"><?php echo htmlspecialchars($_SESSION['email']); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
