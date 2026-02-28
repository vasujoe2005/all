<?php
require_once '../includes/config.php';
require_once '../includes/auth_session.php';
check_role('admin');

if (!isset($_GET['id'])) {
    header("Location: inventory.php");
    exit();
}

$id = $_GET['id'];
$msg = '';
$error = '';

// Fetch existing data
$stmt = $pdo->prepare("SELECT * FROM medicines WHERE id = :id");
$stmt->execute([':id' => $id]);
$medicine = $stmt->fetch();

if (!$medicine) {
    die("Medicine not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = clean_input($_POST['name']);
    $category_id = clean_input($_POST['category_id']);
    $salt_name = clean_input($_POST['salt_name']);
    $manufacturer = clean_input($_POST['manufacturer']);
    $price = clean_input($_POST['price']);
    $quantity = clean_input($_POST['quantity']);
    $expiry_date = clean_input($_POST['expiry_date']);
    $barcode = clean_input($_POST['barcode']);
    $description = clean_input($_POST['description']);

    if (empty($name) || empty($price)) {
        $error = "Name and Price are required.";
    } else {
        try {
            $sql = "UPDATE medicines SET 
                    name = :name, 
                    category_id = :category_id, 
                    salt_name = :salt_name, 
                    manufacturer = :manufacturer, 
                    price = :price, 
                    quantity = :quantity, 
                    expiry_date = :expiry_date, 
                    barcode = :barcode, 
                    description = :description 
                    WHERE id = :id";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':category_id' => !empty($category_id) ? $category_id : null,
                ':salt_name' => $salt_name,
                ':manufacturer' => $manufacturer,
                ':price' => $price,
                ':quantity' => $quantity,
                ':expiry_date' => $expiry_date,
                ':barcode' => !empty($barcode) ? $barcode : null,
                ':description' => $description,
                ':id' => $id
            ]);
            
            $msg = "Medicine updated successfully!";
            
            // Refresh data
            $stmt = $pdo->prepare("SELECT * FROM medicines WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $medicine = $stmt->fetch();
            
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Medicine - Pharmacy System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    
    <div class="dashboard-wrapper">
        <?php include '../includes/sidebar.php'; ?>
        
        <main class="main-content fade-in">
            <header class="header">
                <div>
                    <h1>Edit Medicine</h1>
                    <p class="text-muted">Update details for <?php echo htmlspecialchars($medicine['name']); ?></p>
                </div>
                <div>
                     <a href="inventory.php" class="btn btn-primary" style="background:#f3f4f6; color:#374151;">
                        <i class="ri-arrow-left-line"></i> Back
                    </a>
                </div>
            </header>

            <div class="card" style="max-width: 800px; margin: 0 auto;">
                <?php if($error): ?>
                    <div style="background: #fef2f2; color: #ef4444; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                <?php if($msg): ?>
                    <div style="background: #ecfdf5; color: #10b981; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                        <?php echo $msg; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label class="form-label">Medicine Name *</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($medicine['name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-control">
                                <option value="">Select Category</option>
                                <?php
                                $cats = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
                                while($c = $cats->fetch()){
                                    $selected = ($c['id'] == $medicine['category_id']) ? 'selected' : '';
                                    echo "<option value='".$c['id']."' $selected>".$c['name']."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Salt Name</label>
                            <input type="text" name="salt_name" class="form-control" value="<?php echo htmlspecialchars($medicine['salt_name']); ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Manufacturer</label>
                            <input type="text" name="manufacturer" class="form-control" value="<?php echo htmlspecialchars($medicine['manufacturer']); ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Price (₹) *</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="<?php echo htmlspecialchars($medicine['price']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Quantity *</label>
                            <input type="number" name="quantity" class="form-control" value="<?php echo htmlspecialchars($medicine['quantity']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Expiry Date *</label>
                            <input type="date" name="expiry_date" class="form-control" value="<?php echo htmlspecialchars($medicine['expiry_date']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Barcode</label>
                            <input type="text" name="barcode" class="form-control" value="<?php echo htmlspecialchars($medicine['barcode']); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($medicine['description']); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" style="margin-top: 1rem;">Update Medicine</button>
                </form>
            </div>

        </main>
    </div>

</body>
</html>
