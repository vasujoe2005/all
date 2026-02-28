<?php
require_once '../includes/db.php';
require_once 'includes/header.php';

// Handle Status Update
if (isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['update_status'];
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->execute([$status, $booking_id]);
}

// Fetch All Bookings
$stmt = $pdo->query("SELECT b.*, u.name as user_name, t.name as tour_name FROM bookings b JOIN users u ON b.user_id = u.id JOIN tours t ON b.tour_id = t.id ORDER BY b.booking_date DESC");
$bookings = $stmt->fetchAll();
?>

<div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
    <h2>Manage Bookings</h2>
</div>

<div class="glass-card" style="padding: 2rem;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; border-bottom: 1px solid #e2e8f0;">
                <th style="padding: 0.75rem;">ID</th>
                <th style="padding: 0.75rem;">User</th>
                <th style="padding: 0.75rem;">Tour</th>
                <th style="padding: 0.75rem;">Travel Date</th>
                 <th style="padding: 0.75rem;">Pax</th>
                <th style="padding: 0.75rem;">Total</th>
                <th style="padding: 0.75rem;">Status</th>
                <th style="padding: 0.75rem;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($bookings as $row): ?>
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 0.75rem;">#<?php echo $row['id']; ?></td>
                <td style="padding: 0.75rem;"><?php echo htmlspecialchars($row['user_name']); ?></td>
                <td style="padding: 0.75rem;"><?php echo htmlspecialchars($row['tour_name']); ?></td>
                <td style="padding: 0.75rem;"><?php echo date('M d, Y', strtotime($row['travel_date'])); ?></td>
                 <td style="padding: 0.75rem;"><?php echo $row['adults']; ?> A, <?php echo $row['children']; ?> C</td>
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
                <td style="padding: 0.75rem;">
                    <form method="POST" style="display: flex; gap: 0.5rem;">
                        <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                        <?php if($row['status'] !== 'confirmed'): ?>
                            <button type="submit" name="update_status" value="confirmed" class="btn" style="padding: 0.25rem 0.5rem; background: #22c55e; color: white; font-size: 0.8rem;"><i class="fa-solid fa-check"></i></button>
                        <?php endif; ?>
                        <?php if($row['status'] !== 'cancelled'): ?>
                            <button type="submit" name="update_status" value="cancelled" class="btn" style="padding: 0.25rem 0.5rem; background: #ef4444; color: white; font-size: 0.8rem;"><i class="fa-solid fa-xmark"></i></button>
                        <?php endif; ?>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
