<?php
session_start();
require 'db.php'; // Include the database connection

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
    if (isset($_POST['product_name'], $_POST['price'], $_POST['stock_amount'], $_POST['category_id'], $_FILES['image_upload'])) {
        
        $product_name = $_POST['product_name'];
        $price = $_POST['price'];
        $stock_amount = $_POST['stock_amount'];
        $category_id = $_POST['category_id']; // Assuming you have categories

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
                $stmt = $pdo->prepare("INSERT INTO products (name, price, stock_amount, category_id, image_path) VALUES (?, ?, ?, ?, ?)");
                if ($stmt->execute([$product_name, $price, $stock_amount, $category_id, $target_file])) {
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
    <title>Shopkeeper Dashboard - Sports Store</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to the external CSS file -->
    <style>
        body {
            background-color: #fff5f0; /* Light coral background for the entire page */
            font-family: Arial, sans-serif; /* Set a default font */
        }

        header {
            text-align: center;
            padding: 20px;
            background-color: #ff6f61; /* Coral background */
            color: white; /* White text */
        }

        .container {
            max-width: 800px; /* Limit the width of the container */
            margin: 20px auto; /* Center the container */
            padding: 20px; /* Padding inside the container */
            background:#fff5f0; /* Light blue background color */
            border-radius: 5px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        h2 {
            color: #ff6f61; /* Coral color for headings */
        }

        .button-container {
            text-align: center; /* Center buttons */
            margin-top: 20px; /* Space above buttons */
        }

        .button-container a {
            margin: 0 10px; /* Space between buttons */
            color: #fff; /* White text for buttons */
            text-decoration: none; /* Remove underline */
            padding: 10px 15px; /* Padding for buttons */
            border-radius: 4px; /* Rounded corners */
            background: #ff6f61; /* Coral background for buttons */
        }

        .button-container a:hover {
            background: #ff7043; /* Darker coral on hover */
        }

        footer {
            background-color: #ff6f61; /* Coral background for footer */
            color: #fff; /* White text color */
            text-align: center; /* Center text in footer */
            padding: 10px; /* Padding for footer */
            position: relative; /* Positioning for footer */
            bottom: 0; /* Stick to the bottom */
            width: 100%; /* Full width */
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
        }

        .message {
            color: #ff6f61; /* Coral color for messages */
            text-align: center; /* Center messages */
            margin: 10px 0; /* Space above and below messages */
        }

        .message.success {
            color: green; /* Color for success messages */
        }
    </style>
</head>
<body>
    <header>
        <h1>Sports Store</h1>
        <h2 style="color:#ffff">Shopkeeper Dashboard</h2>
        <div class="button-container">
            <a href="index.php" class="btn">Home</a>
            <a href="products.php" class="btn">View Products</a>
            <a href="logout.php" class="btn">Logout</a>
        </div>
    </header>
    
    <div class="container">
        <form method="POST" action="" enctype="multipart/form-data"> <!-- Ensure enctype is set -->
            <input type="text" name="product_name" placeholder="Product Name" required>
            <input type="number" name="price" placeholder="Price" required>
            <input type="number" name="stock_amount" placeholder="Stock Amount" required>
            <input type="number" name="category_id" placeholder="Category ID" required>
            
            <!-- Image upload field -->
            <input type="file" name="image_upload" accept="image/*" required> <!-- Ensure this is correct -->

            <button type="submit">Add Product</button>
        </form>

        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'successfully') !== false ? 'success' : ''; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <div>
            <h5>Contact Us</h5>
            <p>Email: info@sportsstore.com</p>
            <p>Phone: +91 9865324710</p>
        </div>
        <div>
            <h5>Address</h5>
            <p>Main Street</p>
            <p>City, State, ZIP</p>
        </div>
    </footer>
</body>
</html>