<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fleet Management - Car Rental & Booking Management System</title>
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

        /* Tables & Forms */
        .table { color: white; border-color: rgba(255,255,255,0.1); }
        .table thead th { border-bottom: 2px solid rgba(255,255,255,0.2); color: var(--accent-color); font-weight: 600; }
        .table td { border-color: rgba(255,255,255,0.1); vertical-align: middle; }
        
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
        option { background: #302b63; color: white; }
        
        /* Modals */
        .modal-content {
            background: #1f1b3c;
            border: var(--glass-border);
            color: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
        }
        .modal-header, .modal-footer { border-color: rgba(255,255,255,0.1); }
        .btn-close { filter: invert(1); }

        .btn-custom {
            background: var(--gradient-1);
            border: none;
            color: white;
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 600;
        }
        .btn-custom:hover { transform: translateY(-2px); color: white; }

        /* Badges */
        .status-available { background: rgba(40, 167, 69, 0.2); color: #28a745; border: 1px solid #28a745; }
        .status-unavailable { background: rgba(220, 53, 69, 0.2); color: #dc3545; border: 1px solid #dc3545; }
        .status-maintenance { background: rgba(255, 193, 7, 0.2); color: #ffc107; border: 1px solid #ffc107; }
        .badge { padding: 8px 12px; border-radius: 30px; font-weight: 500; }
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
                        <a class="nav-link active" href="index.php?page=admin&section=cars"><i class="fas fa-car me-2"></i>Fleet</a>
                        <a class="nav-link" href="index.php?page=admin&section=bookings"><i class="fas fa-calendar-check me-2"></i>Bookings</a>
                        <a class="nav-link" href="index.php?page=admin&section=users"><i class="fas fa-users me-2"></i>Users</a>
                        <a class="nav-link" href="index.php?page=admin&section=reports"><i class="fas fa-chart-line me-2"></i>Reports</a>
                    </nav>
                </div>
            </div>

            <div class="col-md-9 col-lg-10">
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="mb-0">Fleet Management</h3>
                        <button class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addCarModal"><i class="fas fa-plus me-2"></i>Add Vehicle</button>
                    </div>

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
                                    <th>Car Details</th>
                                    <th>Type</th>
                                    <th>Price/Day</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($cars as $car): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></div>
                                            <div class="text-white-50 small"><?php echo htmlspecialchars($car['year']); ?></div>
                                        </td>
                                        <td><?php echo htmlspecialchars($car['type']); ?></td>
                                        <td class="fw-bold text-info">₹<?php echo htmlspecialchars($car['price_per_day']); ?></td>
                                        <td>
                                            <span class="badge status-<?php echo $car['availability_status']; ?>">
                                                <?php echo ucfirst($car['availability_status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-light me-2" onclick="editCar(<?php echo $car['id']; ?>)">Edit</button>
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteCar(<?php echo $car['id']; ?>)">Delete</button>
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

    <!-- Add Car Modal -->
    <div class="modal fade" id="addCarModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Vehicle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="index.php?page=admin&section=cars" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Brand</label>
                                <input type="text" class="form-control" name="brand" required placeholder="e.g. Toyota">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Model</label>
                                <input type="text" class="form-control" name="model" required placeholder="e.g. Camry">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Year</label>
                                <input type="number" class="form-control" name="year" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Type</label>
                                <select class="form-select" name="type" required>
                                    <option value="SUV">SUV</option>
                                    <option value="Sedan">Sedan</option>
                                    <option value="Hatchback">Hatchback</option>
                                    <option value="Luxury">Luxury</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Fuel Type</label>
                                <select class="form-select" name="fuel_type" required>
                                    <option value="Petrol">Petrol</option>
                                    <option value="Diesel">Diesel</option>
                                    <option value="Electric">Electric</option>
                                    <option value="Hybrid">Hybrid</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Mileage</label>
                                <input type="text" class="form-control" name="mileage" placeholder="e.g. 15,000 km">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Seating Capacity</label>
                                <input type="number" class="form-control" name="seating_capacity" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Price per Day (₹)</label>
                                <input type="number" step="0.01" class="form-control" name="price_per_day" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Availability Status</label>
                            <select class="form-select" name="availability_status" required>
                                <option value="available">Available</option>
                                <option value="unavailable">Unavailable</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Vehicle Image</label>
                            <div class="d-flex mb-2">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="image_source" id="addImgSourceFile" value="file" checked onchange="toggleImageInput('add', 'file')">
                                    <label class="form-check-label" for="addImgSourceFile">Upload File</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="image_source" id="addImgSourceUrl" value="url" onchange="toggleImageInput('add', 'url')">
                                    <label class="form-check-label" for="addImgSourceUrl">Image URL</label>
                                </div>
                            </div>
                            <div id="addImageFileContainer">
                                <input type="file" class="form-control" name="image_file" accept="image/*">
                            </div>
                            <div id="addImageUrlContainer" class="d-none">
                                <input type="url" class="form-control" name="image_url" placeholder="https://example.com/car.jpg">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-custom">Add Vehicle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Car Modal -->
    <div class="modal fade" id="editCarModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Vehicle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="index.php?page=admin&section=cars" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" id="editCarId">
                    <div class="modal-body" id="editCarForm">
                        <!-- Form will be populated by JavaScript -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-custom">Update Vehicle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editCar(carId) {
            fetch('index.php?page=admin&section=cars&action=get&id=' + carId)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('editCarId').value = data.id;
                    /* JS Template String using single quotes for HTML attributes to avoid conflicts */
                    document.getElementById('editCarForm').innerHTML = `
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Brand</label>
                                <input type="text" class="form-control" name="brand" value="${data.brand}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Model</label>
                                <input type="text" class="form-control" name="model" value="${data.model}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Year</label>
                                <input type="number" class="form-control" name="year" value="${data.year}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Type</label>
                                <select class="form-select" name="type" required>
                                    <option value="SUV" ${data.type == 'SUV' ? 'selected' : ''}>SUV</option>
                                    <option value="Sedan" ${data.type == 'Sedan' ? 'selected' : ''}>Sedan</option>
                                    <option value="Hatchback" ${data.type == 'Hatchback' ? 'selected' : ''}>Hatchback</option>
                                    <option value="Luxury" ${data.type == 'Luxury' ? 'selected' : ''}>Luxury</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Fuel Type</label>
                                <select class="form-select" name="fuel_type" required>
                                    <option value="Petrol" ${data.fuel_type == 'Petrol' ? 'selected' : ''}>Petrol</option>
                                    <option value="Diesel" ${data.fuel_type == 'Diesel' ? 'selected' : ''}>Diesel</option>
                                    <option value="Electric" ${data.fuel_type == 'Electric' ? 'selected' : ''}>Electric</option>
                                    <option value="Hybrid" ${data.fuel_type == 'Hybrid' ? 'selected' : ''}>Hybrid</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Mileage</label>
                                <input type="text" class="form-control" name="mileage" value="${data.mileage}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Seating Capacity</label>
                                <input type="number" class="form-control" name="seating_capacity" value="${data.seating_capacity}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Price per Day (₹)</label>
                                <input type="number" step="0.01" class="form-control" name="price_per_day" value="${data.price_per_day}" required>
                            </div>
                        </div>
                    `;
                    
                    // Add Image Fields to HTML
                    const imageHtml = `
                        <div class="mb-3">
                            <label class="form-label">Availability Status</label>
                            <select class="form-select" name="availability_status" required>
                                <option value="available" ${data.availability_status == 'available' ? 'selected' : ''}>Available</option>
                                <option value="unavailable" ${data.availability_status == 'unavailable' ? 'selected' : ''}>Unavailable</option>
                                <option value="maintenance" ${data.availability_status == 'maintenance' ? 'selected' : ''}>Maintenance</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                             <label class="form-label">Current Image</label>
                             <div class="mb-2">
                                ${data.image_path ? 
                                    (data.image_path.startsWith('http') ? 
                                        `<img src="${data.image_path}" alt="Car Image" style="height: 100px; border-radius: 10px;">` : 
                                        `<img src="${data.image_path}" alt="Car Image" style="height: 100px; border-radius: 10px;">`
                                    ) : '<span class="text-white-50">No image available</span>'
                                }
                             </div>
                             
                            <label class="form-label">Update Image</label>
                            <div class="d-flex mb-2">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="image_source" id="editImgSourceFile" value="file" checked onchange="toggleImageInput('edit', 'file')">
                                    <label class="form-check-label" for="editImgSourceFile">Upload File</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="image_source" id="editImgSourceUrl" value="url" onchange="toggleImageInput('edit', 'url')">
                                    <label class="form-check-label" for="editImgSourceUrl">Image URL</label>
                                </div>
                            </div>
                            <div id="editImageFileContainer">
                                <input type="file" class="form-control" name="image_file" accept="image/*">
                            </div>
                            <div id="editImageUrlContainer" class="d-none">
                                <input type="url" class="form-control" name="image_url" placeholder="https://example.com/car.jpg">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3">${data.description}</textarea>
                        </div>
                    `;
                    
                    document.getElementById('editCarForm').innerHTML += imageHtml;
                    new bootstrap.Modal(document.getElementById('editCarModal')).show();
                });
        }
        
        function toggleImageInput(mode, type) {
            const fileContainer = document.getElementById(mode + 'ImageFileContainer');
            const urlContainer = document.getElementById(mode + 'ImageUrlContainer');
            
            if (type === 'file') {
                fileContainer.classList.remove('d-none');
                urlContainer.classList.add('d-none');
                // Clear URL input
                urlContainer.querySelector('input').value = '';
            } else {
                fileContainer.classList.add('d-none');
                urlContainer.classList.remove('d-none');
                // Clear file input
                fileContainer.querySelector('input').value = '';
            }
        }

        function deleteCar(carId) {
            if (confirm('Are you sure you want to delete this vehicle?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php?page=admin&section=cars';
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'delete';
                
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'id';
                idInput.value = carId;
                
                form.appendChild(actionInput);
                form.appendChild(idInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
