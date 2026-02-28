<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: packages.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM tours WHERE id = ?");
$stmt->execute([$_GET['id']]);
$tour = $stmt->fetch();

if (!$tour) {
    echo "<div class='container section'><h3>Tour not found.</h3></div>";
    require_once 'includes/footer.php';
    exit;
}
?>

<div class="header-spacer" style="height: 80px;"></div>

<div class="container section">
    <div class="glass-card" style="overflow: hidden;">
        <div style="height: 400px; overflow: hidden;">
             <img src="<?php echo (filter_var($tour['image'] ?? '', FILTER_VALIDATE_URL)) ? $tour['image'] : 'assets/images/' . (!empty($tour['image']) ? $tour['image'] : 'hero-bg.jpg'); ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="<?php echo htmlspecialchars($tour['name']); ?>">
        </div>
        
        <div style="padding: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h1 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($tour['name']); ?></h1>
                    <div style="color: #64748b; font-size: 1.1rem;">
                        <i class="fa-solid fa-location-dot" style="margin-right: 0.5rem; color: var(--primary);"></i> <?php echo htmlspecialchars($tour['location']); ?>
                        <span style="margin: 0 1rem;">|</span>
                        <i class="fa-solid fa-clock" style="margin-right: 0.5rem; color: var(--primary);"></i> <?php echo htmlspecialchars($tour['duration']); ?>
                        <span style="margin: 0 1rem;">|</span>
                         <i class="fa-solid fa-tag" style="margin-right: 0.5rem; color: var(--primary);"></i> <?php echo htmlspecialchars($tour['type']); ?>
                    </div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 2rem; font-weight: 700; color: var(--primary);">₹<?php echo number_format($tour['price']); ?></div>
                    <div style="font-size: 0.9rem; color: #64748b;">per adult</div>
                    <?php if(($tour['child_price'] ?? 0) > 0): ?>
                         <div style="font-size: 1.5rem; font-weight: 700; color: var(--secondary); margin-top: 0.5rem;">₹<?php echo number_format($tour['child_price']); ?></div>
                         <div style="font-size: 0.9rem; color: #64748b;">per child</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem;">
                <div>
                    <h3 style="margin-bottom: 1rem;">Overview</h3>
                    <p style="line-height: 1.8; color: #475569; margin-bottom: 2rem;">
                        <?php echo nl2br(htmlspecialchars($tour['description'])); ?>
                    </p>
                    
                    <h3 style="margin-bottom: 1rem;">Itinerary & Features</h3>
                     <p style="line-height: 1.8; color: #475569;">
                        <!-- Placeholder for itinerary since it wasn't in the initial condensed schema, just using description or generic text -->
                        Experience the best of <?php echo htmlspecialchars($tour['location']); ?> with our carefully curated itinerary. 
                    </p>
                </div>
                
                <div>
                    <div class="glass" style="padding: 2rem; border-radius: 16px;">
                        <h3 style="margin-bottom: 1.5rem;">Book This Tour</h3>
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <form action="booking_process.php" method="POST">
                                <input type="hidden" name="tour_id" value="<?php echo $tour['id']; ?>">
                                <div class="form-group" style="margin-bottom: 1rem;">
                                    <label>Travel Date</label>
                                    <input type="date" name="travel_date" required min="<?php echo date('Y-m-d'); ?>">
                                </div>
                                <div class="form-group" style="margin-bottom: 1rem;">
                                    <label>Adults</label>
                                    <input type="number" name="adults" value="1" min="1" required class="input-field" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;"> 
                                </div>
                                <div class="form-group" style="margin-bottom: 1rem;">
                                    <label>Children</label>
                                    <input type="number" name="children" value="0" min="0" class="input-field" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
                                </div>
                                <button type="submit" class="btn btn-primary" style="width: 100%;">Proceed to Booking</button>
                            </form>
                        <?php else: ?>
                            <p style="margin-bottom: 1rem;">Please login to book this tour.</p>
                            <a href="login.php" class="btn btn-primary" style="width: 100%; text-align: center;">Login Now</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
