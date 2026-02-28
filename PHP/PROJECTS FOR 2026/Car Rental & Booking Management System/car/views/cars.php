<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Cars - Car Rental & Booking Management System</title>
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

        .filter-section {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: var(--glass-border);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 40px;
        }

        .car-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: var(--glass-border);
            border-radius: 20px;
            overflow: hidden;
            transition: transform 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .car-card:hover { transform: translateY(-10px); background: rgba(255,255,255,0.15); }

        .car-image {
            height: 200px;
            background: rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .car-details { padding: 25px; flex-grow: 1; display: flex; flex-direction: column; }
        .car-title { font-size: 1.4rem; font-weight: 700; margin-bottom: 10px; }
        .car-meta { color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-bottom: 15px; }
        
        .price-tag {
            font-size: 1.5rem;
            font-weight: 700;
            color: #4cc9f0;
        }

        .btn-custom {
            background: var(--gradient-1);
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
            color: white;
            font-weight: 600;
            width: 100%;
            margin-top: auto;
        }
        .btn-custom:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4); color: white; }
        .btn-disabled { background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.4); cursor: not-allowed; }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 10px;
            padding: 12px;
        }
        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--accent-color);
            color: white;
            box-shadow: none;
        }
        .form-label { color: rgba(255,255,255,0.8); }
        option { background: #302b63; color: white; }

        .badge-available { background: rgba(40, 167, 69, 0.2); color: #28a745; border: 1px solid #28a745; }
        .badge-unavailable { background: rgba(220, 53, 69, 0.2); color: #dc3545; border: 1px solid #dc3545; }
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
                        <a class="nav-link active" href="index.php?page=cars">Browse Fleet</a>
                    </li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=dashboard">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=logout">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=login">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=register">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="mb-4 fw-bold">Our Premium Fleet</h2>

        <!-- Filters -->
        <div class="filter-section">
            <form method="GET" action="index.php" class="row g-3">
                <input type="hidden" name="page" value="cars">
                <div class="col-md-3">
                    <label for="type" class="form-label">Vehicle Type</label>
                    <select class="form-select" id="type" name="type">
                        <option value="">All Types</option>
                        <option value="SUV" <?php echo (isset($_GET['type']) && $_GET['type'] == 'SUV') ? 'selected' : ''; ?>>SUV</option>
                        <option value="Sedan" <?php echo (isset($_GET['type']) && $_GET['type'] == 'Sedan') ? 'selected' : ''; ?>>Sedan</option>
                        <option value="Hatchback" <?php echo (isset($_GET['type']) && $_GET['type'] == 'Hatchback') ? 'selected' : ''; ?>>Hatchback</option>
                        <option value="Luxury" <?php echo (isset($_GET['type']) && $_GET['type'] == 'Luxury') ? 'selected' : ''; ?>>Luxury</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="brand" class="form-label">Brand</label>
                    <input type="text" class="form-control" id="brand" name="brand" value="<?php echo isset($_GET['brand']) ? $_GET['brand'] : ''; ?>" placeholder="e.g., Tesla">
                </div>
                <div class="col-md-2">
                    <label for="min_price" class="form-label">Min Price</label>
                    <input type="number" class="form-control" id="min_price" name="min_price" value="<?php echo isset($_GET['min_price']) ? $_GET['min_price'] : ''; ?>">
                </div>
                <div class="col-md-2">
                    <label for="max_price" class="form-label">Max Price</label>
                    <input type="number" class="form-control" id="max_price" name="max_price" value="<?php echo isset($_GET['max_price']) ? $_GET['max_price'] : ''; ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-custom w-100">Apply Filters</button>
                </div>
            </form>
        </div>

        <!-- Cars Grid -->
        <div class="row g-4">
            <?php if(count($cars) > 0): ?>
                <?php foreach($cars as $row): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="car-card">
                            <div class="car-image">
                                <?php if($row['image_path']): ?>
                                    <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="Car Image" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <i class="fas fa-car fa-4x text-white-50"></i>
                                <?php endif; ?>
                            </div>
                            <div class="car-details">
                                <h5 class="car-title"><?php echo htmlspecialchars($row['year'] . ' ' . $row['brand'] . ' ' . $row['model']); ?></h5>
                                <div class="car-meta">
                                    <span class="me-2"><i class="fas fa-gas-pump me-1"></i><?php echo htmlspecialchars($row['fuel_type']); ?></span>
                                    <span class="me-2"><i class="fas fa-cog me-1"></i><?php echo htmlspecialchars($row['type']); ?></span>
                                    <span><i class="fas fa-users me-1"></i><?php echo htmlspecialchars($row['seating_capacity']); ?></span>
                                </div>
                                <p class="mb-4 text-white-50 small"><?php echo htmlspecialchars(substr($row['description'], 0, 90)); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <span class="price-tag">₹<?php echo htmlspecialchars($row['price_per_day']); ?><small class="text-white-50 fs-6 fw-normal">/day</small></span>
                                    <span class="badge rounded-pill <?php echo $row['availability_status'] == 'available' ? 'badge-available' : 'badge-unavailable'; ?>">
                                        <?php echo ucfirst($row['availability_status']); ?>
                                    </span>
                                </div>
                                <?php if($row['availability_status'] == 'available'): ?>
                                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                        <button class="btn btn-custom btn-disabled w-100" disabled>Admin View</button>
                                    <?php else: ?>
                                        <a href="index.php?page=booking&car_id=<?php echo $row['id']; ?>" class="btn btn-custom">Book Now</a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <button class="btn btn-custom btn-disabled w-100" disabled>Unavailable</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-white-50 mb-3"></i>
                        <h3>No cars found</h3>
                        <p class="text-white-50">Try adjusting your filters or check back later.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
