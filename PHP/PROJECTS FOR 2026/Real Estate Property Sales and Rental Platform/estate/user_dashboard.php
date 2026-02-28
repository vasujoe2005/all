<?php
include 'includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch Favorites
$sql_favs = "SELECT p.*, f.id as fav_id 
             FROM favorites f 
             JOIN properties p ON f.property_id = p.id 
             WHERE f.user_id = '$user_id' 
             ORDER BY f.created_at DESC";
$favorites = $conn->query($sql_favs);

// Fetch Bookings
$sql_bookings = "SELECT b.*, p.title as property_title, p.id as property_id 
                 FROM bookings b 
                 JOIN properties p ON b.property_id = p.id 
                 WHERE b.user_id = '$user_id' 
                 ORDER BY b.created_at DESC";
$bookings = $conn->query($sql_bookings);

include 'includes/header.php';
?>

<div class="container" style="padding: 60px 20px;">
    <h1 style="margin-bottom: 30px;">My Dashboard</h1>

    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
        <button class="btn btn-primary" onclick="showSection('bookings')">My Visit Requests</button>
        <button class="btn btn-outline" onclick="showSection('favorites')">My Favorites</button>
    </div>

    <!-- Bookings Section -->
    <div id="bookings-section">
        <h2 style="margin-bottom: 20px;">Status of Visits</h2>
        <?php if ($bookings->num_rows > 0): ?>
            <div class="table-container" style="overflow-x: auto; background: var(--card-bg); border-radius: 16px; border: 1px solid var(--glass-border); padding: 20px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid var(--glass-border);">
                            <th style="padding: 15px;">Property</th>
                            <th style="padding: 15px;">Requested Date</th>
                            <th style="padding: 15px;">Status</th>
                            <th style="padding: 15px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($bk = $bookings->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid var(--glass-border);">
                            <td colspan="4" style="padding: 0;">
                                <?php if($bk['status'] == 'confirmed'): ?>
                                    <div style="background: rgba(16, 185, 129, 0.1); color: var(--success); padding: 10px 15px; font-size: 0.9rem; border-left: 4px solid var(--success);">
                                        <i class="fas fa-check-circle"></i> You can visit <strong><?php echo htmlspecialchars($bk['property_title']); ?></strong> on <strong><?php echo date('M d, Y', strtotime($bk['visit_date'])); ?></strong>. This visit is confirmed and scheduled.
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--glass-border);">
                            <td style="padding: 15px;">
                                <a href="property_detail.php?id=<?php echo $bk['property_id']; ?>" style="color: var(--primary); text-decoration: none;">
                                    <?php echo htmlspecialchars($bk['property_title']); ?>
                                </a>
                            </td>
                            <td style="padding: 15px;"><?php echo date('M d, Y', strtotime($bk['visit_date'])); ?></td>
                            <td style="padding: 15px;">
                                <span style="
                                    text-transform: uppercase; font-size: 0.8rem; padding: 4px 8px; border-radius: 4px;
                                    background: <?php 
                                        if($bk['status'] == 'confirmed') echo 'rgba(16, 185, 129, 0.2); color: var(--success);';
                                        elseif($bk['status'] == 'rejected') echo 'rgba(239, 68, 68, 0.2); color: var(--danger);'; 
                                        else echo 'rgba(245, 158, 11, 0.2); color: orange;';
                                    ?>
                                ">
                                    <?php echo $bk['status']; ?>
                                </span>
                            </td>
                            <td style="padding: 15px;">
                                <a href="property_detail.php?id=<?php echo $bk['property_id']; ?>" class="btn btn-outline" style="padding: 5px 10px; font-size: 0.8rem;">View</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="color: var(--text-muted);">You haven't booked any visits yet.</p>
        <?php endif; ?>
    </div>

    <!-- Favorites Section -->
    <div id="favorites-section" style="display: none;">
        <h2 style="margin-bottom: 20px;">Favorited Properties</h2>
        <?php if ($favorites->num_rows > 0): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;">
                <?php while($prop = $favorites->fetch_assoc()): ?>
                    <div style="background: var(--card-bg); border-radius: 16px; overflow: hidden; border: 1px solid var(--glass-border); transition: transform 0.3s ease;">
                        <?php
                            // Fetch one image
                            $pid = $prop['id'];
                            $img = $conn->query("SELECT image_path FROM property_images WHERE property_id='$pid' LIMIT 1")->fetch_assoc();
                            $bg_img = $img ? htmlspecialchars($img['image_path']) : 'images/placeholder.svg';
                        ?>
                        <div style="height: 200px; background-image: url('<?php echo $bg_img; ?>'); background-size: cover; background-position: center;"></div>
                        <div style="padding: 20px;">
                            <h3 style="font-size: 1.2rem; margin-bottom: 10px;"><?php echo htmlspecialchars($prop['title']); ?></h3>
                            <div style="color: var(--primary); font-weight: bold; font-size: 1.1rem; margin-bottom: 10px;">₹<?php echo number_format($prop['price']); ?></div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <a href="property_detail.php?id=<?php echo $prop['id']; ?>" class="btn btn-primary" style="padding: 8px 15px; font-size: 0.9rem;">View Details</a>
                                <a href="toggle_favorite.php?id=<?php echo $prop['id']; ?>" style="color: #ec4899; font-size: 1.2rem;"><i class="fas fa-heart"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p style="color: var(--text-muted);">No favorite properties yet.</p>
        <?php endif; ?>
    </div>

</div>

<script>
function showSection(section) {
    document.getElementById('bookings-section').style.display = 'none';
    document.getElementById('favorites-section').style.display = 'none';
    
    document.getElementById(section + '-section').style.display = 'block';
}
</script>

