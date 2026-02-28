<?php
require_once '../includes/db.php';
require_once 'includes/header.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM tours WHERE id = ?")->execute([$id]);
    echo "<script>window.location.href='packages.php';</script>";
}

$tours = $pdo->query("SELECT * FROM tours ORDER BY id DESC")->fetchAll();
?>

<div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
    <h2>Manage Packages</h2>
    <a href="package_form.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add New Package</a>
</div>

<div class="glass-card" style="padding: 2rem;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; border-bottom: 1px solid #e2e8f0;">
                <th style="padding: 0.75rem;">ID</th>
                <th style="padding: 0.75rem;">Image</th>
                <th style="padding: 0.75rem;">Name</th>
                <th style="padding: 0.75rem;">Location</th>
                <th style="padding: 0.75rem;">Price</th>
                <th style="padding: 0.75rem;">Type</th>
                <th style="padding: 0.75rem;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($tours as $tour): ?>
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 0.75rem;">#<?php echo $tour['id']; ?></td>
                <td style="padding: 0.75rem;">
                     <img src="<?php echo (filter_var($tour['image'] ?? '', FILTER_VALIDATE_URL)) ? $tour['image'] : '../assets/images/' . (!empty($tour['image']) ? $tour['image'] : 'hero-bg.jpg'); ?>" style="width: 50px; height: 50px; border-radius: 4px; object-fit: cover;">
                </td>
                <td style="padding: 0.75rem; font-weight: 500;"><?php echo htmlspecialchars($tour['name']); ?></td>
                <td style="padding: 0.75rem;"><?php echo htmlspecialchars($tour['location']); ?></td>
                <td style="padding: 0.75rem;">₹<?php echo number_format($tour['price']); ?></td>
                <td style="padding: 0.75rem;"><?php echo htmlspecialchars($tour['type']); ?></td>
                <td style="padding: 0.75rem;">
                    <a href="package_form.php?id=<?php echo $tour['id']; ?>" class="btn" style="padding: 0.25rem 0.5rem; background: #3b82f6; color: white; font-size: 0.8rem; margin-right: 0.5rem;"><i class="fa-solid fa-edit"></i></a>
                    <a href="packages.php?delete=<?php echo $tour['id']; ?>" onclick="return confirm('Are you sure?')" class="btn" style="padding: 0.25rem 0.5rem; background: #ef4444; color: white; font-size: 0.8rem;"><i class="fa-solid fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
