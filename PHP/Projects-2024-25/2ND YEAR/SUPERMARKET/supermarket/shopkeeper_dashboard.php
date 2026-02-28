<?php
session_start();
require 'db.php'; // Include database connection

// Initialize message variable
$message = "";

// Check if user is logged in and is a shopkeeper
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'shopkeeper') {
    header("Location: login.php");
    exit();
}

// Handle adding products
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if the required POST variables are set
    if (isset($_POST['product_name'], $_POST['description'], $_POST['price'], $_POST['stock_amount'], $_POST['category_id'], $_POST['expiration_date'], $_FILES['image_upload'])) {
        
        $product_name = $_POST['product_name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $stock_amount = $_POST['stock_amount'];
        $category_id = $_POST['category_id']; // Assuming you have categories
        $expiration_date = $_POST['expiration_date']; // Get expiration date

        // Handle image upload
        $image_file = $_FILES['image_upload'];

        // Define the target directory for image uploads
        $target_directory = "images/";
        $target_file = $target_directory . basename($image_file["name"]);
        $uploadOk = 1;

        // Check if the image file is a valid image
        if ($image_file['tmp_name'] && @getimagesize($image_file["tmp_name"])) {
            // Valid image
        } else {
            $message = "File is not a valid image.";
            $uploadOk = 0;
        }

        // Check if file already exists
        if (file_exists($target_file)) {
            $message = "Sorry, file already exists.";
            $uploadOk = 0;
        }

        // Check file size (limit to 5MB)
        if ($image_file["size"] > 5000000) {
            $message = "Sorry, your file is too large.";
            $uploadOk = 0;
        }

        // Allow certain file formats
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (!in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
            $message = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            $uploadOk = 0;
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            // Do nothing, message is already set
        } else {
            // Try to upload the file
            if (move_uploaded_file($image_file["tmp_name"], $target_file)) {
                // Successfully uploaded
                $message = "The file " . htmlspecialchars(basename($image_file["name"])) . " has been uploaded.";

                // Insert product into the database
                $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock_amount, category_id, expiration_date, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
                if ($stmt->execute([$product_name, $description, $price, $stock_amount, $category_id, $expiration_date, $target_file])) {
                    $message .= " Product added successfully.";
                } else {
                    $message .= " Error: " . $stmt->errorInfo()[2];
                }
            } else {
                $message = "Sorry, there was an error uploading your file.";
            }
        }
    } else {
        $message = "Please fill in all required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopkeeper Dashboard</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to the external CSS file -->
</head>
<body>
    <header>
        <h1>JACSI Supermarket</h1>
        <h1>SHOPKEEPER DASHBOARD</h1>
    </header>
    <header>
        <div class="button-container">
            <a href="index.php"class="btn">Home</a>
            <a href="products.php" class="btn">View Products</a>
            <a href="logout.php" class="btn">Logout</a>
        </div>
    </header>
    <form method="POST" action="" enctype="multipart/form-data"> <!-- Ensure enctype is set -->
        <input type="text" name="product_name" placeholder="Product Name" required>
        <textarea name="description" placeholder="Product Description" required></textarea>
        <input type="number" name="price" placeholder="Price" required>
        <input type="number" name="stock_amount" placeholder="Stock Amount" required>
        <input type="number" name="category_id" placeholder="Category ID" required>
        <input type="date" name="expiration_date" placeholder="Expiration Date" required>
        
        <!-- Image upload field -->
        <input type="file" name="image_upload" accept="image/*" required> <!-- Ensure this is correct -->

        <button type="submit">Add Product</button>
    </form>
    <?php if ($message): ?>
        <div class="message <?php echo strpos($message, 'successfully') !== false ? 'success' : ''; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
</body>
</html>