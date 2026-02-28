<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Build Query
$sql = "SELECT * FROM tours WHERE 1=1";
$params = [];

if (isset($_GET['location']) && !empty($_GET['location'])) {
    $sql .= " AND location LIKE ?";
    $params[] = "%" . $_GET['location'] . "%";
}

if (isset($_GET['type']) && !empty($_GET['type'])) {
    $sql .= " AND type = ?";
    $params[] = $_GET['type'];
}

if (isset($_GET['price']) && !empty($_GET['price'])) {
    $sql .= " AND price <= ?";
    $params[] = $_GET['price'];
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tours = $stmt->fetchAll();
?>

<div class="header-spacer" style="height: 80px;"></div>

<div class="container section">
    <div class="section-header">
        <h2 class="section-title">All Packages</h2>
        <p>Explore our wide range of travel packages.</p>
    </div>

    <!-- Filter Bar (simplified version of search) -->
    <div class="glass-card" style="padding: 1.5rem; margin-bottom: 3rem;">
        <form action="packages.php" method="GET" class="search-form">
            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" value="<?php echo htmlspecialchars($_GET['location'] ?? ''); ?>" placeholder="Search...">
            </div>
            <div class="form-group">
                <label>Type</label>
                <select name="type">
                    <option value="">All Types</option>
                    <option value="Leisure" <?php if(($_GET['type'] ?? '') == 'Leisure') echo 'selected'; ?>>Leisure</option>
                    <option value="Adventure" <?php if(($_GET['type'] ?? '') == 'Adventure') echo 'selected'; ?>>Adventure</option>
                    <option value="Religious" <?php if(($_GET['type'] ?? '') == 'Religious') echo 'selected'; ?>>Religious</option>
                </select>
            </div>
            <div class="form-group">
                <label>Max Price</label>
                <select name="price">
                    <option value="">Any</option>
                    <option value="1000" <?php if(($_GET['price'] ?? '') == '1000') echo 'selected'; ?>>₹1000</option>
                    <option value="2000" <?php if(($_GET['price'] ?? '') == '2000') echo 'selected'; ?>>₹2000</option>
                </select>
            </div>
            <button class="btn btn-primary">Filter</button>
        </form>
    </div>

    <?php if (count($tours) > 0): ?>
    <div class="tours-grid">
        <?php foreach($tours as $tour): ?>
            <div class="glass-card tour-card">
                <img src="<?php echo (filter_var($tour['image'] ?? '', FILTER_VALIDATE_URL)) ? $tour['image'] : 'assets/images/' . (!empty($tour['image']) ? $tour['image'] : 'hero-bg.jpg'); ?>" alt="<?php echo htmlspecialchars($tour['name']); ?>" class="tour-card-img">
                <div class="tour-card-content">
                    <div class="tour-meta">
                        <span><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($tour['location']); ?></span>
                        <span><i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($tour['duration']); ?></span>
                    </div>
                    <h3><?php echo htmlspecialchars($tour['name']); ?></h3>
                    <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 1rem;"><?php echo substr(htmlspecialchars($tour['description']), 0, 100) . '...'; ?></p>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="tour-price">₹<?php echo number_format($tour['price']); ?></span>
                        <a href="package_details.php?id=<?php echo $tour['id']; ?>" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <p style="text-align: center; font-size: 1.2rem; color: #64748b;">No tours found matching your criteria.</p>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
