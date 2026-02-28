<?php
include 'includes/db_connect.php';
include 'includes/header.php';

// Check if user is logged in and is specifically an agent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'agent') {
    header("Location: index.php");
    exit();
}

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $location = $_POST['location'];
    $amenities = $_POST['amenities'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO properties (user_id, title, description, type, price, location, amenities, status) 
            VALUES ('$user_id', '$title', '$description', '$type', '$price', '$location', '$amenities', 'pending')";

    if ($conn->query($sql) === TRUE) {
        $last_id = $conn->insert_id;
        
        // Handle Image Upload or URL
        $img_path = null;
        if(isset($_POST['image_url']) && !empty($_POST['image_url'])) {
            $img_path = $conn->real_escape_string($_POST['image_url']);
        }

        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
            $target_dir = "uploads/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $target_file = $target_dir . time() . "_" . basename($_FILES["image"]["name"]);
            
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $img_path = $target_file;
            }
        }

        if ($img_path) {
            $img_sql = "INSERT INTO property_images (property_id, image_path) VALUES ('$last_id', '$img_path')";
            $conn->query($img_sql);
        }
        
        $success = "Property posted successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<div class="container" style="padding: 60px 20px;">
    <h1 class="section-title">Post New Property</h1>
    
    <div class="auth-form" style="max-width: 800px;">
        <?php if($success): ?>
            <div style="background: rgba(16, 185, 129, 0.2); color: var(--success); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Property Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Luxury Villa in Downtown" required>
                </div>
                <div class="form-group">
                    <label>Property Type</label>
                    <select name="type" class="form-control" required>
                        <option value="flat">Flat / Apartment</option>
                        <option value="villa">Villa</option>
                        <option value="land">Land</option>
                        <option value="commercial">Commercial</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Price (₹)</label>
                    <input type="number" name="price" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="5" required></textarea>
            </div>

            <div class="form-group">
                <label>Amenities (comma separated, e.g. Pool, Gym, WiFi)</label>
                <input type="text" name="amenities" class="form-control">
            </div>

            <div class="form-group">
                <label>Main Image (File Upload)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            
            <div style="text-align: center; margin: 10px 0; color: var(--text-muted);">OR</div>

            <div class="form-group">
                <label>Main Image (URL)</label>
                <input type="url" name="image_url" class="form-control" placeholder="https://example.com/image.jpg">
            </div>

            <button type="submit" class="btn btn-primary">Post Property</button>
        </form>
    </div>
</div>

