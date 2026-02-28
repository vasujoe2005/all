<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Public Transport Pass System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* Landing Page Specific Styles */
        body {
            background-color: #f8fafc;
        }
        
        /* Navbar Override */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        /* Hero Section */
        .hero-section {
            padding: 180px 20px 100px;
            background: linear-gradient(180deg, #ecfdf5 0%, #f0fdf4 50%, #f8fafc 100%);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-badge {
            display: inline-block;
            background: #d1fae5;
            color: #065f46;
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 2rem;
            letter-spacing: 0.5px;
        }

        .hero-title {
            font-size: 3.5rem;
            line-height: 1.1;
            font-weight: 800;
            color: #0f172a;
            max-width: 900px;
            margin: 0 auto 1.5rem;
            letter-spacing: -1px;
        }
        
        .hero-title span {
            color: #10b981; /* Primary Emerald */
            position: relative;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: #64748b;
            max-width: 600px;
            margin: 0 auto 3rem;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        
        .btn-xl {
            padding: 1rem 2rem;
            font-size: 1.1rem;
        }

        /* Features Section */
        .features-section {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-header h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #0f172a;
        }
        
        .section-header p {
            font-size: 1.1rem;
            color: #64748b;
        }

        .feature-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: white;
            padding: 2.5rem;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -5px rgba(0, 0, 0, 0.1);
            border-color: #10b981;
        }
        
        .icon-box {
            width: 60px;
            height: 60px;
            background: #ecfdf5;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            color: #10b981;
        }

        .feature-card h3 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #0f172a;
        }

        .feature-card p {
            color: #64748b;
            line-height: 1.6;
        }

        /* CTA Section */
        .cta-section {
            background: #064e3b;
            padding: 80px 20px;
            text-align: center;
            color: white;
            margin-top: 80px;
        }
        
        .cta-content {
            max-width: 700px;
            margin: 0 auto;
        }

        .bg-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(#10b981 1px, transparent 1px);
            background-size: 40px 40px;
            opacity: 0.1;
            z-index: 0;
            pointer-events: none;
        }

    </style>
</head>
<body>
    <nav class="navbar">
        <div style="display: flex; align-items: center; justify-content: space-between; width: 100%; max-width: 1200px; margin: 0 auto;">
            <a href="index.php" class="logo" style="display: flex; align-items: center; text-decoration: none;">
                <i data-lucide="bus" style="color: #10b981; width: 24px; height: 24px;"></i> 
                <span style="color: #0f172a; margin-left: 0.75rem; font-weight: 700; font-size: 1.25rem;">Online Public Transport Pass System</span>
            </a>
            
            <ul class="nav-links" style="display: flex; gap: 2rem; align-items: center; list-style: none;">
                <li><a href="index.php" style="text-decoration: none; color: #0f172a; font-weight: 500;">Home</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="<?php echo $_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'dashboard.php'; ?>" class="btn btn-primary" style="color: white !important; padding: 0.5rem 1.25rem; border-radius: 8px;">Dashboard</a></li>
                <?php else: ?>
                    <li><a href="login.php" style="text-decoration: none; color: #64748b; font-weight: 500;">Sign In</a></li>
                    <li><a href="register.php" class="btn btn-primary" style="color: white !important; font-size: 0.9rem; padding: 0.6rem 1.25rem; border-radius: 8px; text-decoration: none; background: #10b981; display: inline-block;">Get Started</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="bg-pattern"></div>
        <div style="position: relative; z-index: 1;">
            <div class="hero-badge">Digital & Contactless</div>
            <h1 class="hero-title">
                The Future of Public <br>
                <span>Transport Ticketing</span>
            </h1>
            <p class="hero-subtitle">
                Apply for bus and train passes online in seconds. <br>Secure, paperless, and instantly verified.
            </p>
            <div class="hero-buttons">
                <a href="register.php" class="btn btn-primary btn-xl" style="box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.4);">
                    Apply for Pass
                </a>
                <a href="login.php" class="btn btn-secondary btn-xl">
                    Check Status
                </a>
            </div>
            
            <!-- Floating Image/Mockup Effect -->
            <div style="margin-top: 4rem; position: relative;">
                <div style="background: white; border-radius: 20px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15); max-width: 900px; margin: 0 auto; overflow: hidden; border: 1px solid #e2e8f0; padding: 1rem;">
                    <!-- Simple UI Representation -->
                    <div style="display: flex; gap: 1rem; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem; margin-bottom: 1rem;">
                         <div style="display: flex; gap: 0.5rem; margin-left: 1rem;">
                            <div style="width: 12px; height: 12px; border-radius: 50%; background: #ef4444;"></div>
                            <div style="width: 12px; height: 12px; border-radius: 50%; background: #f59e0b;"></div>
                            <div style="width: 12px; height: 12px; border-radius: 50%; background: #10b981;"></div>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 2rem; padding: 2rem; text-align: left;">
                         <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px;">
                            <div style="height: 8px; width: 40%; background: #cbd5e1; border-radius: 4px; margin-bottom: 1rem;"></div>
                            <div style="height: 8px; width: 80%; background: #e2e8f0; border-radius: 4px; margin-bottom: 0.5rem;"></div>
                            <div style="height: 8px; width: 70%; background: #e2e8f0; border-radius: 4px;"></div>
                         </div>
                         <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px;">
                            <div style="height: 8px; width: 40%; background: #cbd5e1; border-radius: 4px; margin-bottom: 1rem;"></div>
                            <div style="height: 8px; width: 80%; background: #e2e8f0; border-radius: 4px; margin-bottom: 0.5rem;"></div>
                            <div style="height: 8px; width: 70%; background: #e2e8f0; border-radius: 4px;"></div>
                         </div>
                         <div style="background: #f0fdf4; padding: 1.5rem; border-radius: 12px; border: 1px solid #d1fae5;">
                            <div style="height: 8px; width: 40%; background: #10b981; border-radius: 4px; margin-bottom: 1rem;"></div>
                            <div style="height: 8px; width: 80%; background: #d1fae5; border-radius: 4px; margin-bottom: 0.5rem;"></div>
                            <div style="height: 8px; width: 60%; background: #d1fae5; border-radius: 4px;"></div>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="features-section">
        <div class="section-header">
            <h2>Why Choose Digital Passes?</h2>
            <p>Streamline your daily commute with our smart solution.</p>
        </div>
        
        <div class="feature-cards">
            <div class="feature-card">
                <div class="icon-box">
                    <i data-lucide="zap" size="24"></i>
                </div>
                <h3>Instant Approval</h3>
                <p>Submit your documents online and get verified in record time. No more standing in long queues.</p>
            </div>
            
            <div class="feature-card">
                 <div class="icon-box">
                    <i data-lucide="shield-check" size="24"></i>
                </div>
                <h3>Secure & Verifiable</h3>
                <p>Every pass comes with a unique QR code that can be instantly scanned and verified by authorities.</p>
            </div>
            
            <div class="feature-card">
                 <div class="icon-box">
                    <i data-lucide="smartphone" size="24"></i>
                </div>
                <h3>Always Accessible</h3>
                <p>Your pass lives on your phone. Log in anytime to download or print your latest travel document.</p>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="cta-content">
            <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem;">Ready to save time?</h2>
            <p style="margin-bottom: 2rem; color: #a7f3d0; font-size: 1.1rem;">Join thousands of commuters who have switched to the smart way of traveling.</p>
            <a href="register.php" class="btn" style="background: white; color: #064e3b; padding: 1rem 2.5rem; font-size: 1.1rem; border: none;">Create Free Account</a>
        </div>
    </section>
    
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
