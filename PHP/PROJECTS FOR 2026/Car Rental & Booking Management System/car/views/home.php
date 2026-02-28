<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental & Booking Management System - Premium Car Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4895ef;
            --gradient-1: linear-gradient(135deg, #4361ee 0%, #4cc9f0 100%);
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: 1px solid rgba(255, 255, 255, 0.2);
            --glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: #0f0c29;
            background: linear-gradient(to right, #24243e, #302b63, #0f0c29);
            min-height: 100vh;
            color: white;
            overflow-x: hidden;
        }

        .navbar {
            padding: 20px 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 500;
            margin-left: 20px;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background: var(--accent-color);
            transition: width 0.3s;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .hero-section {
            padding: 100px 0;
            position: relative;
            z-index: 1;
        }

        .hero-card {
            background: var(--glass-bg);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: var(--glass-border);
            border-radius: 24px;
            padding: 40px;
            box-shadow: var(--glass-shadow);
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 40px;
            color: rgba(255, 255, 255, 0.8);
        }

        .btn-custom {
            background: var(--gradient-1);
            border: none;
            border-radius: 50px;
            padding: 15px 40px;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.4);
            color: white;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 30px;
            margin-top: 30px;
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.1);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            line-height: 70px;
            text-align: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
            font-size: 1.8rem;
            color: var(--accent-color);
        }

        .floating-shapes div {
            position: absolute;
            width: 60px;
            height: 60px;
            background-color: transparent;
            border: 2px solid rgba(255, 255, 255, 0.1);
            z-index: 0;
        }

        .floating-shapes div:nth-child(1) {
            top: 20%;
            left: 10%;
            animation: float 10s linear infinite;
        }
        
        .floating-shapes div:nth-child(2) {
            top: 60%;
            right: 10%;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            animation: float 15s linear infinite;
        }

        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
        }

    </style>
</head>
<body>
    <div class="floating-shapes">
        <div></div>
        <div></div>
    </div>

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

    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h1 class="hero-title">Experience the <br><span style="color: var(--accent-color)">Perfect Drive</span></h1>
                    <p class="hero-subtitle">Premium rental cars for every journey. From luxury sedans to powerful SUVs, we have the fleet to match your lifestyle.</p>
                    <a href="index.php?page=cars" class="btn btn-custom">Find Your Car <i class="fas fa-arrow-right ms-2"></i></a>
                    
                    <div class="mt-5 d-flex gap-4">
                        <div>
                            <h3 class="mb-0 fw-bold">50+</h3>
                            <small class="text-white-50">Premium Cars</small>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">1k+</h3>
                            <small class="text-white-50">Happy Clients</small>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">24/7</h3>
                            <small class="text-white-50">Support</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-card">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="feature-card text-center h-100">
                                    <div class="feature-icon mx-auto">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <h4>Easy Booking</h4>
                                    <p class="text-white-50 small">Book your ride in seconds with our streamlined process.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="feature-card text-center h-100">
                                    <div class="feature-icon mx-auto">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <h4>Secure Travel</h4>
                                    <p class="text-white-50 small">Fully insured and maintained fleet for your safety.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="feature-card text-center h-100">
                                    <div class="feature-icon mx-auto">
                                        <i class="fas fa-tags"></i>
                                    </div>
                                    <h4>Best Prices</h4>
                                    <p class="text-white-50 small">Competitive rates with no hidden fees.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="feature-card text-center h-100">
                                    <div class="feature-icon mx-auto">
                                        <i class="fas fa-headset"></i>
                                    </div>
                                    <h4>Premium Support</h4>
                                    <p class="text-white-50 small">We are here to help you 24/7 anywhere.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
