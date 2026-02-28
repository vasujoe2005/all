<?php
require_once 'includes/db.php';

// Fetch featured tours
$stmt = $pdo->query("SELECT * FROM tours ORDER BY id DESC LIMIT 3");
$featured_tours = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<header class="hero">
    <div class="container hero-content">
        <h1>Discover Your Next <span class="text-gradient">Adventure</span></h1>
        <p>Explore the world's most beautiful destinations with our premium tour packages. Unforgettable memories await.</p>
        <div class="hero-btns">
            <a href="packages.php" class="btn btn-primary">Explore Tours</a>
        </div>
    </div>
</header>

<!-- Search Section -->
<div class="container">
    <div class="search-box glass-card">
        <form action="packages.php" method="GET" class="search-form">
            <div class="form-group">
                <label for="destination"><i class="fa-solid fa-location-dot"></i> Destination</label>
                <input type="text" name="location" id="destination" placeholder="Where do you want to go?">
            </div>
            
            <div class="form-group">
                <label for="date"><i class="fa-regular fa-calendar"></i> Date</label>
                <input type="date" name="date" id="date">
            </div>
            
            <div class="form-group">
                <label for="type"><i class="fa-solid fa-umbrella-beach"></i> Type</label>
                <select name="type" id="type">
                    <option value="">Any Type</option>
                    <option value="Leisure">Leisure</option>
                    <option value="Adventure">Adventure</option>
                    <option value="Religious">Religious</option>
                    <option value="Business">Business</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="price"><i class="fa-solid fa-tag"></i> Max Price</label>
                <select name="price" id="price">
                    <option value="">Any Price</option>
                    <option value="1000">₹1000</option>
                    <option value="2000">₹2000</option>
                    <option value="5000">₹5000+</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
        </form>
    </div>
</div>

<!-- Featured Tours Section -->
<section class="section" id="tours">
    <div class="container">
        <div class="section-header">
            <p class="section-subtitle">Top Destinations</p>
            <h2 class="section-title">Popular Tour Packages</h2>
        </div>
        
        <div class="tours-grid">
            <?php foreach($featured_tours as $tour): ?>
            <div class="glass-card tour-card">
                <!-- Placeholder image logic or use specific ones if available -->
                <img src="<?php echo (filter_var($tour['image'] ?? '', FILTER_VALIDATE_URL)) ? $tour['image'] : 'assets/images/' . (!empty($tour['image']) ? $tour['image'] : 'hero-bg.jpg'); ?>" alt="<?php echo htmlspecialchars($tour['name']); ?>" class="tour-card-img">
                
                <div class="tour-card-content">
                    <div class="tour-meta">
                        <span><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($tour['location']); ?></span>
                        <span><i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($tour['duration']); ?></span>
                    </div>
                    
                    <h3 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($tour['name']); ?></h3>
                    <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 1rem;"><?php echo substr(htmlspecialchars($tour['description']), 0, 100) . '...'; ?></p>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                        <span class="tour-price">₹<?php echo number_format($tour['price']); ?></span>
                        <a href="package_details.php?id=<?php echo $tour['id']; ?>" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">View Details</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align: center; margin-top: 3rem;">
            <a href="packages.php" class="btn btn-secondary">View All Packages</a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section" style="background: white;">
    <div class="container">
        <div class="section-header">
            <p class="section-subtitle">Why Choose Us</p>
            <h2 class="section-title">We Make Travel Easy</h2>
        </div>
        
        <div class="tours-grid">
            <div style="text-align: center; padding: 2rem;">
                <div style="width: 60px; height: 60px; background: #e0f2fe; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; color: var(--primary); font-size: 1.5rem;">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <h3>Expert Guides</h3>
                <p style="color: #64748b; margin-top: 0.5rem;">Our guides are experts in their fields and will give you the best experience.</p>
            </div>
            
            <div style="text-align: center; padding: 2rem;">
                <div style="width: 60px; height: 60px; background: #e0f2fe; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; color: var(--primary); font-size: 1.5rem;">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <h3>Easy Booking</h3>
                <p style="color: #64748b; margin-top: 0.5rem;">Book your tour in just a few clicks with our easy-to-use booking system.</p>
            </div>
            
            <div style="text-align: center; padding: 2rem;">
                <div style="width: 60px; height: 60px; background: #e0f2fe; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; color: var(--primary); font-size: 1.5rem;">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p style="color: #64748b; margin-top: 0.5rem;">We are here to help you 24/7 with any questions or issues you may have.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
