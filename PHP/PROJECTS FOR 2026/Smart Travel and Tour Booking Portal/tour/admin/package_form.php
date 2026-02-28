<?php
require_once '../includes/db.php';
require_once 'includes/header.php';

$id = $_GET['id'] ?? null;
$tour = null;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM tours WHERE id = ?");
    $stmt->execute([$id]);
    $tour = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $location = $_POST['location'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $type = $_POST['type'];
    $capacity = $_POST['capacity'];
    $child_price = $_POST['child_price'];
    $description = $_POST['description'];
    
    // Image Upload Logic
    $image = $tour['image'] ?? '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/images/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = basename($_FILES["image"]["name"]);
        }
    } elseif (!empty($_POST['image_url'])) {
        $image = $_POST['image_url'];
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE tours SET name=?, location=?, price=?, child_price=?, duration=?, type=?, capacity=?, description=?, image=? WHERE id=?");
        $stmt->execute([$name, $location, $price, $child_price, $duration, $type, $capacity, $description, $image, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO tours (name, location, price, child_price, duration, type, capacity, description, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $location, $price, $child_price, $duration, $type, $capacity, $description, $image]);
    }
    
    echo "<script>window.location.href='packages.php';</script>";
}
?>

<div style="margin-bottom: 2rem;">
    <h2><?php echo $id ? 'Edit' : 'Add New'; ?> Package</h2>
</div>

<div class="glass-card" style="padding: 2rem; max-width: 800px;">
    <form method="POST" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: #475569;">Package Name</label>
                <input type="text" name="name" value="<?php echo $tour['name'] ?? ''; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 6px;">
            </div>
            
            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: #475569;">Location</label>
                <input type="text" name="location" value="<?php echo $tour['location'] ?? ''; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 6px;">
            </div>
            
            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: #475569;">Adult Price (₹)</label>
                <input type="number" step="0.01" name="price" value="<?php echo $tour['price'] ?? ''; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 6px;">
            </div>

             <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: #475569;">Child Price (₹)</label>
                 <input type="number" step="0.01" name="child_price" value="<?php echo $tour['child_price'] ?? ''; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 6px;">
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: #475569;">Capacity (Seats)</label>
                <input type="number" name="capacity" value="<?php echo $tour['capacity'] ?? '20'; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 6px;">
            </div>
            
            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: #475569;">Duration</label>
                <input type="text" name="duration" value="<?php echo $tour['duration'] ?? ''; ?>" placeholder="e.g. 5 Days" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 6px;">
            </div>
            
            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: #475569;">Type</label>
                <select name="type" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 6px;">
                    <option value="Leisure" <?php if(($tour['type'] ?? '') == 'Leisure') echo 'selected'; ?>>Leisure</option>
                    <option value="Adventure" <?php if(($tour['type'] ?? '') == 'Adventure') echo 'selected'; ?>>Adventure</option>
                    <option value="Religious" <?php if(($tour['type'] ?? '') == 'Religious') echo 'selected'; ?>>Religious</option>
                    <option value="Business" <?php if(($tour['type'] ?? '') == 'Business') echo 'selected'; ?>>Business</option>
                </select>
            </div>
            
            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: #475569;">Image</label>
                <input type="file" name="image" style="width: 100%; padding: 0.5rem; border: 1px solid #e2e8f0; border-radius: 6px; margin-bottom: 0.5rem;">
                <input type="text" name="image_url" placeholder="Or enter Image URL" value="<?php echo (isset($tour['image']) && filter_var($tour['image'], FILTER_VALIDATE_URL)) ? $tour['image'] : ''; ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 6px;">
                <?php if(!empty($tour['image'])): ?>
                    <small style="display: block; margin-top: 0.5rem; color: #64748b;">Current: <?php echo htmlspecialchars($tour['image']); ?></small>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: #475569;">Description</label>
            <textarea name="description" rows="5" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 6px;"><?php echo $tour['description'] ?? ''; ?></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">Save Package</button>
        <a href="packages.php" class="btn btn-secondary" style="margin-left: 1rem;">Cancel</a>
    </form>
</div>

</body>
</html>
