<?php
require_once '../includes/db.php';
require_once 'includes/header.php';

// Fetch stats
$users_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$bookings_count = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$tours_count = $pdo->query("SELECT COUNT(*) FROM tours")->fetchColumn();
$revenue = $pdo->query("SELECT SUM(total_price) FROM bookings WHERE status='confirmed'")->fetchColumn();
?>

<div style="margin-bottom: 2rem;">
    <h2>Dashboard Overview</h2>
    <p style="color: #64748b;">Welcome back, Admin.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
    <div class="glass-card" style="padding: 1.5rem;">
        <div style="color: #64748b; margin-bottom: 0.5rem;">Total Bookings</div>
        <div style="font-size: 2rem; font-weight: 700; color: var(--primary);"><?php echo $bookings_count; ?></div>
    </div>
    
    <div class="glass-card" style="padding: 1.5rem;">
        <div style="color: #64748b; margin-bottom: 0.5rem;">Total Users</div>
        <div style="font-size: 2rem; font-weight: 700; color: var(--secondary);"><?php echo $users_count; ?></div>
    </div>
    
    <div class="glass-card" style="padding: 1.5rem;">
        <div style="color: #64748b; margin-bottom: 0.5rem;">Active Tours</div>
        <div style="font-size: 2rem; font-weight: 700; color: #10b981;"><?php echo $tours_count; ?></div>
    </div>
    
    <div class="glass-card" style="padding: 1.5rem;">
        <div style="color: #64748b; margin-bottom: 0.5rem;">Revenue</div>
        <div style="font-size: 2rem; font-weight: 700; color: #f59e0b;">₹<?php echo number_format($revenue, 2); ?></div>
    </div>
</div>

<div class="glass-card" style="padding: 2rem;">
    <h3 style="margin-bottom: 1.5rem;">Recent Bookings</h3>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; border-bottom: 1px solid #e2e8f0;">
                <th style="padding: 0.75rem;">ID</th>
                <th style="padding: 0.75rem;">User</th>
                <th style="padding: 0.75rem;">Tour</th>
                <th style="padding: 0.75rem;">Date</th>
                <th style="padding: 0.75rem;">Details</th> <!-- Added details for view -->
                <th style="padding: 0.75rem;">Amount</th>
                <th style="padding: 0.75rem;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT b.*, u.name as user_name, t.name as tour_name FROM bookings b JOIN users u ON b.user_id = u.id JOIN tours t ON b.tour_id = t.id ORDER BY b.booking_date DESC LIMIT 5");
            while ($row = $stmt->fetch()):
            ?>
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 0.75rem;">#<?php echo $row['id']; ?></td>
                <td style="padding: 0.75rem;"><?php echo htmlspecialchars($row['user_name']); ?></td>
                <td style="padding: 0.75rem;"><?php echo htmlspecialchars($row['tour_name']); ?></td>
                <td style="padding: 0.75rem;"><?php echo date('M d, Y', strtotime($row['travel_date'])); ?></td>
                 <td style="padding: 0.75rem;"><?php echo $row['adults']; ?> Adults, <?php echo $row['children']; ?> Children</td>
                <td style="padding: 0.75rem;">₹<?php echo number_format($row['total_price'], 2); ?></td>
                <td style="padding: 0.75rem;">
                    <span style="padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; 
                        <?php 
                            if($row['status'] == 'confirmed') echo 'background: #dcfce7; color: #166534;';
                            elseif($row['status'] == 'cancelled') echo 'background: #fee2e2; color: #991b1b;';
                            else echo 'background: #fff7ed; color: #9a3412;';
                        ?>">
                        <?php echo ucfirst($row['status']); ?>
                    </span>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
     <div style="margin-top: 1rem; text-align: right;">
        <a href="bookings.php" class="btn btn-secondary" style="font-size: 0.9rem;">View All Bookings</a>
    </div>
</div>

</body>
</html>
