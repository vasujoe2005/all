<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Car - Car Rental & Booking Management System</title>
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

        .booking-container {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: var(--glass-border);
            border-radius: 20px;
            padding: 40px;
            box-shadow: var(--glass-shadow);
            max-width: 600px;
            margin: 0 auto;
        }

        .car-summary {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-custom {
            background: var(--gradient-1);
            border: none;
            color: white;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            width: 100%;
        }
        .btn-custom:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4); color: white; }

        /* Form Controls */
        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 10px;
            padding: 12px;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--accent-color);
            color: white;
            box-shadow: none;
        }
        .form-label { color: rgba(255,255,255,0.8); }
        
        /* Date input icon override for dark theme compatibility if supported by browser, else default system */
        ::-webkit-calendar-picker-indicator { filter: invert(1); }

        .price-summary {
            background: rgba(67, 97, 238, 0.1);
            border-radius: 15px;
            padding: 20px;
            margin-top: 25px;
            border: 1px solid rgba(67, 97, 238, 0.3);
            display: none; /* Controlled by JS */
        }
        
        .alert { border-radius: 10px; }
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

    <div class="container mt-5 mb-5">
        <div class="booking-container">
            <h2 class="text-center mb-4">Confirm Reservation</h2>

            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger bg-danger bg-opacity-25 text-white border-danger mb-4"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <div class="car-summary">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <?php if($car->image_path): ?>
                            <img src="<?php echo htmlspecialchars($car->image_path); ?>" alt="Car Image" style="width: 100px; height: 60px; object-fit: cover; border-radius: 8px;">
                        <?php else: ?>
                            <i class="fas fa-car fa-2x text-white-50"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h4 class="mb-1"><?php echo htmlspecialchars($car->year . ' ' . $car->brand . ' ' . $car->model); ?></h4>
                        <div class="text-white-50 small">
                            <?php echo htmlspecialchars($car->type); ?> • <?php echo htmlspecialchars($car->fuel_type); ?> • <?php echo htmlspecialchars($car->seating_capacity); ?> Pax
                        </div>
                    </div>
                    <div class="ms-auto text-end">
                        <div class="h4 mb-0 text-info">₹<?php echo htmlspecialchars($car->price_per_day); ?></div>
                        <div class="small text-white-50">per day</div>
                    </div>
                </div>
            </div>

            <form method="POST" action="index.php?page=booking" id="bookingForm">
                <input type="hidden" name="car_id" value="<?php echo $car->id; ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="start_date" class="form-label">Pickup Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="end_date" class="form-label">Return Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                </div>

                <div class="price-summary" id="priceSummary">
                    <h5 class="mb-3">Payment Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50">Duration</span>
                        <span id="duration" class="fw-bold">0 days</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50">Rate</span>
                        <span class="fw-bold">₹<?php echo htmlspecialchars($car->price_per_day); ?> /day</span>
                    </div>
                    <hr class="border-secondary my-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h5 mb-0">Total</span>
                        <span id="totalPrice" class="h4 mb-0 text-info">₹0.00</span>
                    </div>
                </div>

                <button type="submit" class="btn btn-custom mt-4">Complete Booking</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('start_date').addEventListener('change', function() {
            // Update end date min attribute
            document.getElementById('end_date').min = this.value;
            
            // If end date is now invalid (before new start date), clear it
            if(document.getElementById('end_date').value && document.getElementById('end_date').value < this.value) {
                document.getElementById('end_date').value = '';
            }
            calculatePrice();
        });
        document.getElementById('end_date').addEventListener('change', calculatePrice);

        function calculatePrice() {
            const startDateStr = document.getElementById('start_date').value;
            const endDateStr = document.getElementById('end_date').value;
            
            if (!startDateStr || !endDateStr) {
                 document.getElementById('priceSummary').style.display = 'none';
                 return;
            }

            const startDate = new Date(startDateStr);
            const endDate = new Date(endDateStr);
            const today = new Date();
            today.setHours(0,0,0,0);

            const pricePerDay = <?php echo $car->price_per_day; ?>;
            const summaryDiv = document.getElementById('priceSummary');

            // Client-side validation for past dates
            if (startDate < today) {
                alert('Pickup date cannot be in the past.');
                document.getElementById('start_date').value = '';
                summaryDiv.style.display = 'none';
                return;
            }

            if (startDate && endDate && startDate < endDate) {
                const timeDiff = endDate.getTime() - startDate.getTime();
                const days = Math.ceil(timeDiff / (1000 * 3600 * 24));
                const totalPrice = days * pricePerDay;

                document.getElementById('duration').textContent = days + ' days';
                document.getElementById('totalPrice').textContent = '₹' + totalPrice.toFixed(2);
                summaryDiv.style.display = 'block';
            } else {
                summaryDiv.style.display = 'none';
            }
        }
    </script>
</body>
</html>
