<?php
include 'includes/db_connect.php';
include 'includes/header.php';

// Build Query based on filters
// Build Query based on filters
$sql = "SELECT * FROM properties WHERE 1=1";

if(isset($_GET['status']) && !empty($_GET['status'])) {
    $status = $conn->real_escape_string($_GET['status']);
    $sql .= " AND status = '$status'";
} else {
    // Default show all public statuses (excluding pending/rejected)
    $sql .= " AND status IN ('available', 'sold', 'rented')";
}

if(isset($_GET['keyword']) && !empty($_GET['keyword'])) {
    $keyword = $conn->real_escape_string($_GET['keyword']);
    $sql .= " AND (title LIKE '%$keyword%' OR description LIKE '%$keyword%' OR amenities LIKE '%$keyword%')";
}

if(isset($_GET['type']) && !empty($_GET['type'])) {
    $type = $conn->real_escape_string($_GET['type']);
    $sql .= " AND type = '$type'";
}

if(isset($_GET['location']) && !empty($_GET['location'])) {
    $loc = $conn->real_escape_string($_GET['location']);
    $sql .= " AND location LIKE '%$loc%'";
}

if(isset($_GET['max_price']) && !empty($_GET['max_price'])) {
    $mp = $conn->real_escape_string($_GET['max_price']);
    $sql .= " AND price <= $mp";
}

$sql .= " ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<div class="container" style="padding: 60px 20px;">
    <h1 class="section-title">Available Properties</h1>

    <!-- Search/Filter Bar Reused -->
    <form action="properties.php" method="GET" class="search-box" style="margin-bottom: 50px; position: static; box-shadow: none; background: rgba(255,255,255,0.05);">
        <div class="search-field">
            <input type="text" name="keyword" placeholder="Keyword..." value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
        </div>
        <div class="search-field">
            <select name="type">
                <option value="">All Types</option>
                <option value="flat" <?php if(isset($_GET['type']) && $_GET['type'] == 'flat') echo 'selected'; ?>>Flat / Apartment</option>
                <option value="villa" <?php if(isset($_GET['type']) && $_GET['type'] == 'villa') echo 'selected'; ?>>Villa</option>
                <option value="land" <?php if(isset($_GET['type']) && $_GET['type'] == 'land') echo 'selected'; ?>>Land</option>
                <option value="commercial" <?php if(isset($_GET['type']) && $_GET['type'] == 'commercial') echo 'selected'; ?>>Commercial</option>
            </select>
        </div>
        <div class="search-field">
            <select name="status">
                <option value="">All Statuses</option>
                <option value="available" <?php if(isset($_GET['status']) && $_GET['status'] == 'available') echo 'selected'; ?>>Available</option>
                <option value="rented" <?php if(isset($_GET['status']) && $_GET['status'] == 'rented') echo 'selected'; ?>>Rented</option>
                <option value="sold" <?php if(isset($_GET['status']) && $_GET['status'] == 'sold') echo 'selected'; ?>>Sold</option>
            </select>
        </div>
        <div class="search-field">
            <input type="number" name="max_price" placeholder="Max Price (₹)..." value="<?php echo isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : ''; ?>">
        </div>
        <div class="search-field">
            <input type="text" name="location" placeholder="Location..." value="<?php echo isset($_GET['location']) ? htmlspecialchars($_GET['location']) : ''; ?>">
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>
    
    <div class="properties-grid">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="property-card">
                    <div class="property-image">
                        <?php
                            $p_id = $row['id'];
                            $img_sql = "SELECT image_path FROM property_images WHERE property_id=$p_id LIMIT 1";
                            $img_res = $conn->query($img_sql);
                            $img_path = 'images/placeholder.svg';
                            if($img_res->num_rows > 0) {
                                $img = $img_res->fetch_assoc();
                                $img_path = $img['image_path']; // Ensure path is correct relative to this file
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
                         <a href="property_detail.php?id=<?php echo $row['id']; ?>" class="btn btn-outline" style="width: 100%; margin-top: 20px; text-align: center;">View Details</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align: center; grid-column: 1/-1;">No properties found matching your criteria.</p>
        <?php endif; ?>
    </div>
</div>

