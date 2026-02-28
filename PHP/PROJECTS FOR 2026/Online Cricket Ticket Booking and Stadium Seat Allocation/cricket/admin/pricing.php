<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stadium_id = $_POST['stadium_id'];
    $zone = $_POST['zone'];
    $new_price = $_POST['price'];

    $stmt = $pdo->prepare("UPDATE seats SET price = ? WHERE stadium_id = ? AND zone = ?");
    if ($stmt->execute([$new_price, $stadium_id, $zone])) {
        flash('success', "Updated prices for $zone zone");
    } else {
        flash('error', "Failed to update prices");
    }
}

$stadiums = $pdo->query("SELECT * FROM stadiums")->fetchAll();
require_once '../includes/header.php';
?>

<h2>Manage Pricing</h2>
<?php echo flash('success'); ?>
<?php echo flash('error'); ?>

<div class="card">
    <h3>Update Zone Pricing</h3>
    <form method="POST">
        <div class="form-group">
            <label>Stadium</label>
            <select name="stadium_id" class="form-control" required>
                <?php foreach ($stadiums as $s): ?>
                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Zone</label>
            <select name="zone" class="form-control" required>
                <option value="VIP">VIP</option>
                <option value="Premium">Premium</option>
                <option value="Regular">Regular</option>
            </select>
        </div>
        <div class="form-group">
            <label>New Price (₹)</label>
            <input type="number" name="price" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Prices</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
