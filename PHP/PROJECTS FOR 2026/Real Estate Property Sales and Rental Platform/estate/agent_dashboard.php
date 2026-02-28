<?php
include 'includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== 'agent') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user info to check role, although we might just let any user see their own properties' inquiries
$sql_user = "SELECT * FROM users WHERE id = '$user_id'";
$result_user = $conn->query($sql_user);
$user = $result_user->fetch_assoc();

// Fetch Inquiries for properties owned by this user
$sql_inquiries = "SELECT i.*, p.title as property_title, u.name as sender_name, u.email as sender_email, u.phone as sender_phone 
                  FROM inquiries i 
                  JOIN properties p ON i.property_id = p.id 
                  JOIN users u ON i.user_id = u.id 
                  WHERE p.user_id = '$user_id' 
                  ORDER BY i.created_at DESC";
$inquiries = $conn->query($sql_inquiries);

// Fetch Bookings for properties owned by this user
$sql_bookings = "SELECT b.*, p.title as property_title, u.name as booker_name, u.email as booker_email, u.phone as booker_phone 
                 FROM bookings b 
                 JOIN properties p ON b.property_id = p.id 
                 JOIN users u ON b.user_id = u.id 
                 WHERE p.user_id = '$user_id' 
                 ORDER BY b.created_at DESC";
$bookings = $conn->query($sql_bookings);

include 'includes/header.php';
?>

<div class="container" style="padding: 60px 20px;">
    <h1 style="margin-bottom: 30px;">My Dashboard</h1>

    <!-- Tabs or Sections -->
    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
        <button class="btn btn-primary" onclick="showSection('inquiries')">Inquiries</button>
        <button class="btn btn-outline" onclick="showSection('bookings')">Bookings</button>
        <button class="btn btn-outline" onclick="showSection('properties')">My Properties</button>
    </div>

    <?php
    // Fetch Agent's Properties
    $my_props = $conn->query("SELECT * FROM properties WHERE user_id='$user_id' ORDER BY created_at DESC");
    ?>

    <div id="inquiries-section">
        <h2 style="margin-bottom: 20px;">Messages & Inquiries</h2>
        <?php if ($inquiries->num_rows > 0): ?>
            <div style="display: grid; gap: 20px;">
                <?php while($inq = $inquiries->fetch_assoc()): ?>
                <div style="background: var(--card-bg); padding: 25px; border-radius: 16px; border: 1px solid var(--glass-border);">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <h3 style="font-size: 1.2rem;"><?php echo htmlspecialchars($inq['property_title']); ?></h3>
                        <span style="color: var(--text-muted); font-size: 0.9rem;"><?php echo date('M d, Y h:i A', strtotime($inq['created_at'])); ?></span>
                    </div>
                    <div style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 10px; margin-bottom: 15px;">
                        "<?php echo nl2br(htmlspecialchars($inq['message'])); ?>"
                        <?php if(!empty($inq['reply'])): ?>
                            <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid rgba(255,255,255,0.1); color: var(--primary);">
                                <strong>Your Reply:</strong><br>
                                <?php echo nl2br(htmlspecialchars($inq['reply'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div style="display: flex; align-items: center; gap: 20px; font-size: 0.9rem; color: var(--text-muted); margin-bottom: 15px;">
                        <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($inq['sender_name']); ?></span>
                        <span><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($inq['sender_email']); ?></span>
                        <span><i class="fas fa-phone"></i> <?php echo htmlspecialchars($inq['sender_phone']); ?></span>
                    </div>
                    
                    <?php if(empty($inq['reply'])): ?>
                    <form action="reply_inquiry.php" method="post" style="display: flex; gap: 10px;">
                        <input type="hidden" name="inquiry_id" value="<?php echo $inq['id']; ?>">
                        <input type="text" name="reply" class="form-control" placeholder="Write a public reply..." required style="flex-grow: 1;">
                        <button type="submit" class="btn btn-primary" style="padding: 8px 15px;">Reply</button>
                    </form>
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p style="color: var(--text-muted);">No inquiries received yet.</p>
        <?php endif; ?>
    </div>

    <div id="bookings-section" style="display: none;">
        <h2 style="margin-bottom: 20px;">Visit Requests</h2>
        <?php if ($bookings->num_rows > 0): ?>
             <div class="table-container" style="overflow-x: auto; background: var(--card-bg); border-radius: 16px; border: 1px solid var(--glass-border); padding: 20px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid var(--glass-border);">
                            <th style="padding: 15px;">Property</th>
                            <th style="padding: 15px;">User</th>
                            <th style="padding: 15px;">Visit Date</th>
                            <th style="padding: 15px;">Status</th>
                            <th style="padding: 15px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($bk = $bookings->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid var(--glass-border);">
                            <td style="padding: 15px;"><?php echo htmlspecialchars($bk['property_title']); ?></td>
                            <td style="padding: 15px;">
                                <div><?php echo htmlspecialchars($bk['booker_name']); ?></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($bk['booker_email']); ?></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($bk['booker_phone']); ?></div>
                            </td>
                            <td style="padding: 15px; font-weight: bold;"><?php echo date('M d, Y', strtotime($bk['visit_date'])); ?></td>
                            <td style="padding: 15px;">
                                <span style="
                                    text-transform: uppercase; font-size: 0.8rem; padding: 4px 8px; border-radius: 4px;
                                    background: <?php 
                                        if($bk['status'] == 'confirmed') echo 'rgba(16, 185, 129, 0.2); color: var(--success);';
                                        elseif($bk['status'] == 'rejected') echo 'rgba(239, 68, 68, 0.2); color: var(--danger);'; // Assume danger var exists or red
                                        else echo 'rgba(245, 158, 11, 0.2); color: orange;';
                                    ?>
                                ">
                                    <?php echo $bk['status']; ?>
                                </span>
                            </td>
                            <td style="padding: 15px;">
                                <?php if($bk['status'] == 'pending'): ?>
                                <a href="update_booking.php?id=<?php echo $bk['id']; ?>&status=confirmed" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">Confirm</a>
                                <a href="update_booking.php?id=<?php echo $bk['id']; ?>&status=rejected" class="btn btn-outline" style="padding: 5px 10px; font-size: 0.8rem; border-color: red; color: red;">Reject</a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="color: var(--text-muted);">No booking requests found.</p>
        <?php endif; ?>
    </div>

    <div id="properties-section" style="display: none;">
        <h2 style="margin-bottom: 20px;">My Listings</h2>
        <?php if ($my_props->num_rows > 0): ?>
            <div class="table-container" style="overflow-x: auto; background: var(--card-bg); border-radius: 16px; border: 1px solid var(--glass-border); padding: 20px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid var(--glass-border);">
                            <th style="padding: 15px;">Title</th>
                            <th style="padding: 15px;">Price</th>
                            <th style="padding: 15px;">Status</th>
                            <th style="padding: 15px;">Update Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($mp = $my_props->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid var(--glass-border);">
                            <td style="padding: 15px;">
                                <a href="property_detail.php?id=<?php echo $mp['id']; ?>" style="color: var(--primary); text-decoration: none;">
                                    <?php echo htmlspecialchars($mp['title']); ?>
                                </a>
                            </td>
                            <td style="padding: 15px;">₹<?php echo number_format($mp['price']); ?></td>
                            <td style="padding: 15px;">
                                <span style="
                                    text-transform: uppercase; font-size: 0.8rem; padding: 4px 8px; border-radius: 4px;
                                    background: <?php 
                                        if($mp['status'] == 'available') echo 'rgba(16, 185, 129, 0.2); color: var(--success);';
                                        elseif($mp['status'] == 'pending') echo 'rgba(245, 158, 11, 0.2); color: orange;';
                                        else echo 'rgba(236, 72, 153, 0.2); color: var(--secondary);';
                                    ?>
                                ">
                                    <?php echo $mp['status']; ?>
                                </span>
                            </td>
                            <td style="padding: 15px;">
                                <?php if($mp['status'] != 'pending' && $mp['status'] != 'rejected'): ?>
                                    <select class="form-control" onchange="window.location.href='update_property_status.php?id=<?php echo $mp['id']; ?>&status='+this.value">
                                        <option value="available" <?php if($mp['status']=='available') echo 'selected'; ?>>Available</option>
                                        <option value="sold" <?php if($mp['status']=='sold') echo 'selected'; ?>>Sold</option>
                                        <option value="rented" <?php if($mp['status']=='rented') echo 'selected'; ?>>Rented</option>
                                    </select>
                                <?php elseif($mp['status'] == 'pending'): ?>
                                    <span style="color: orange; font-style: italic;">Awaiting Approval</span>
                                <?php else: ?>
                                    <span style="color: red;">Rejected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="color: var(--text-muted);">You haven't posted any properties yet.</p>
        <?php endif; ?>
    </div>

</div>

<script>
function showSection(section) {
    document.getElementById('inquiries-section').style.display = 'none';
    document.getElementById('bookings-section').style.display = 'none';
    document.getElementById('properties-section').style.display = 'none';
    
    document.getElementById(section + '-section').style.display = 'block';
}

// Check for URL parameters
const urlParams = new URLSearchParams(window.location.search);
const tab = urlParams.get('tab');
if(tab) {
    if(tab === 'bookings') showSection('bookings');
    else if(tab === 'properties') showSection('properties');
    else showSection('inquiries');
}
</script>

