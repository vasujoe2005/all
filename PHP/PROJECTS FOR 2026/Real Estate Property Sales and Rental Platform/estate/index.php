<?php
include 'includes/db_connect.php';
include 'includes/header.php';

// Fetch featured properties (limit 6)
$sql = "SELECT * FROM properties WHERE status='available' ORDER BY created_at DESC LIMIT 6";
$result = $conn->query($sql);
?>

<section class="hero">
    <div class="container">
        <h1>Discover Your <br> Dream Sanctuary</h1>
        <p>Explore the finest selection of luxury properties, villas, and apartments tailored to your lifestyle.</p>
        
        <form action="properties.php" method="GET" class="search-box">
            <div class="search-field">
                <input type="text" name="keyword" placeholder="Enter keyword (e.g. 'Pool', 'Villa')...">
            </div>
            <div class="search-field">
                <select name="type">
                    <option value="">Property Type</option>
                    <option value="flat">Flat / Apartment</option>
                    <option value="villa">Villa</option>
                    <option value="land">Land</option>
                    <option value="commercial">Commercial</option>
                </select>
            </div>
            <div class="search-field">
                <select name="location">
                    <option value="">Location</option>
                    <!-- Ideally populate mainly from DB -->
                    <option value="New York">New York</option>
                    <option value="Dubai">Dubai</option>
                    <option value="London">London</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Search Now</button>
        </form>
    </div>
</section>

<section class="container">
    <h2 class="section-title">Latest Listings</h2>
    
    <div class="properties-grid">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="property-card">
                    <div class="property-image">
                        <!-- Placeholder or actual image -->
                        <?php
                            // Fetch first image
                            $p_id = $row['id'];
                            $img_sql = "SELECT image_path FROM property_images WHERE property_id=$p_id LIMIT 1";
                            $img_res = $conn->query($img_sql);
                            $img_path = 'images/placeholder.jpg';
                            if($img_res->num_rows > 0) {
                                $img = $img_res->fetch_assoc();
                                $img_path = $img['image_path'];
                            }
                        ?>
                        <img src="<?php echo htmlspecialchars($img_path); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                        <span class="status-badge status-available"><?php echo ucfirst($row['status']); ?></span>
                    </div>
                    <div class="property-details">
                        <div class="property-price">₹<?php echo number_format($row['price']); ?></div>
                        <h3 class="property-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                        <div class="property-location">
                            <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($row['location']); ?>
                        </div>
                        <div class="property-features">
                            <span class="feature"><i class="fas fa-bed"></i> <?php echo rand(2,5); ?> Beds</span> <!-- Mock data for now if not in DB -->
                            <span class="feature"><i class="fas fa-bath"></i> <?php echo rand(1,3); ?> Baths</span>
                            <span class="feature"><i class="fas fa-ruler-combined"></i> 2,500 sqft</span>
                        </div>
                        <a href="property_detail.php?id=<?php echo $row['id']; ?>" class="btn btn-outline" style="width: 100%; margin-top: 20px; text-align: center;">View Details</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-muted);">
                <i class="fas fa-home" style="font-size: 3rem; margin-bottom: 20px;"></i>
                <p>No properties listed yet. Be the first to post!</p>
                <a href="post_property.php" class="btn btn-primary" style="margin-top: 20px;">Post Property</a>
            </div>
        <?php endif; ?>
    </div>
</section>

