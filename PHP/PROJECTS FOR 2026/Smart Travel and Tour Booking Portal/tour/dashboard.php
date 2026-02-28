<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("
    SELECT b.*, t.name as tour_name, t.location, t.image 
    FROM bookings b 
    JOIN tours t ON b.tour_id = t.id 
    WHERE b.user_id = ? 
    ORDER BY b.booking_date DESC
");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();
?>

<div class="header-spacer" style="height: 80px;"></div>

<div class="container section">
    <div class="section-header">
        <h2 class="section-title">My Dashboard</h2>
        <p>Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?>!</p>
    </div>

    <?php if(isset($_GET['booking']) && $_GET['booking'] == 'success'): ?>
        <div style="background: rgba(34, 197, 94, 0.1); color: #22c55e; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; text-align: center;">
            <i class="fa-solid fa-check-circle"></i> Booking request submitted successfully!
        </div>
    <?php endif; ?>

    <h3 style="margin-bottom: 1.5rem;">Your Bookings</h3>

    <?php if (count($bookings) > 0): ?>
        <div style="display: grid; gap: 1.5rem;">
            <?php foreach($bookings as $booking): ?>
                <div class="glass-card" style="padding: 1.5rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                    <div style="display: flex; align-items: center; gap: 1.5rem;">
                        <img src="<?php echo (filter_var($booking['image'] ?? '', FILTER_VALIDATE_URL)) ? $booking['image'] : 'assets/images/' . (!empty($booking['image']) ? $booking['image'] : 'hero-bg.jpg'); ?>" style="width: 100px; height: 100px; border-radius: 8px; object-fit: cover;" alt="Tour Image">
                        <div>
                            <h4 style="font-size: 1.2rem; margin-bottom: 0.25rem;"><?php echo htmlspecialchars($booking['tour_name']); ?></h4>
                            <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 0.5rem;"><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($booking['location']); ?></p>
                            <p style="color: #64748b; font-size: 0.9rem;">Date: <?php echo date('M d, Y', strtotime($booking['travel_date'])); ?></p>
                        </div>
                    </div>
                    
                    <div style="text-align: right;">
                        <div style="font-size: 1.25rem; font-weight: 700; color: var(--primary); margin-bottom: 0.5rem;">₹<?php echo number_format($booking['total_price']); ?></div>
                        <span style="padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600; 
                            <?php 
                                if($booking['status'] == 'confirmed') echo 'background: #dcfce7; color: #166534;';
                                elseif($booking['status'] == 'cancelled') echo 'background: #fee2e2; color: #991b1b;';
                                else echo 'background: #fff7ed; color: #9a3412;';
                            ?>">
                            <?php echo ucfirst($booking['status']); ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="glass-card" style="padding: 3rem; text-align: center;">
            <p style="color: #64748b; margin-bottom: 1.5rem;">You haven't made any bookings yet.</p>
            <a href="packages.php" class="btn btn-primary">Browse Packages</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
