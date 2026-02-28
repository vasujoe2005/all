<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Pharmacy Management System</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background-image: 
                radial-gradient(at 0% 0%, rgba(249, 115, 22, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(251, 146, 60, 0.1) 0px, transparent 50%);
        }
    </style>
</head>
<body>

    <nav style="padding: 1.5rem 2rem; display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto;">
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary-color);">PMS</div>
        <a href="login.php" class="btn btn-primary" style="padding: 0.5rem 1.5rem;">Login</a>
    </nav>

    <div class="container fade-in">
        <div class="hero-section">
            <h1 style="font-size: 3rem; margin-bottom: 1rem; color: #ea580c;">Pharmacy Management System</h1>
            <p style="font-size: 1.25rem; color: var(--text-muted); max-width: 700px; margin: 0 auto 2.5rem;">
                A comprehensive solution for managing pharmacy operations, inventory, billing, and sales reports efficiently and securely.
            </p>
            <a href="login.php" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2.5rem;">Get Started</a>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <i class="ri-medicine-bottle-line" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h3>Inventory Control</h3>
                <p class="text-muted">Track stock levels, manage expiry dates, and categorize medicines with ease.</p>
            </div>
            <div class="feature-card">
                <i class="ri-shopping-cart-2-line" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h3>Smart Billing</h3>
                <p class="text-muted">Fast POS system with barcode support, GST calculation, and instant invoice generation.</p>
            </div>
            <div class="feature-card">
                <i class="ri-line-chart-fill" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h3>Sales Analytics</h3>
                <p class="text-muted">Gain insights with detailed daily sales reports and performance metrics.</p>
            </div>
            <div class="feature-card">
                <i class="ri-shield-user-line" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h3>Secure Access</h3>
                <p class="text-muted">Role-based access control for Admins and Pharmacists to ensure data security.</p>
            </div>
        </div>
    </div>

    <footer style="text-align: center; padding: 2rem; color: var(--text-muted); font-size: 0.875rem;">
        &copy; <?php echo date('Y'); ?> Pharmacy Management System. All rights reserved.
    </footer>

</body>
</html>
