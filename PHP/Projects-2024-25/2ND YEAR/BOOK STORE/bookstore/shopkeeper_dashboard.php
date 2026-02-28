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
    if (isset($_POST['book_name'], $_POST['author'], $_POST['edition'], $_POST['price'], $_POST['stock_amount'], $_POST['category_id'], $_POST['review'], $_POST['description'], $_FILES['image_upload'])) {
        
        $book_name = $_POST['book_name'];
        $author = $_POST['author'];
        $edition = $_POST['edition'];
        $price = $_POST['price'];
        $stock_amount = $_POST['stock_amount'];
        $category_id = $_POST['category_id']; // Assuming you have categories
        $review = $_POST['review'];
        $description = $_POST['description'];
        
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
                $stmt = $pdo->prepare("INSERT INTO books (title, author, edition, price, stock_amount, category_id, review, description, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                if ($stmt->execute([$book_name, $author, $edition, $price, $stock_amount, $category_id, $review, $description, $target_file])) {
                    $message .= " Book added successfully.";
                } else {
                    $message .= " Error: " . implode(", ", $stmt->errorInfo());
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
    <title>Shopkeeper Dashboard - Book Store</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #f5f5dc; /* Light beige background */
            color: #333; /* Default text color */
            font-family: 'Georgia', serif; /* Set a default font for a more literary feel */
        }

        header {
            text-align: center;
            padding: 20px;
            background-color: #8B4513; /* SaddleBrown background */
            color: white; /* White text */
        }

        .container {
            max-width: 800px; /* Limit the width of the container */
            margin: 20px auto; /* Center the container */
            padding: 20px; /* Padding inside the container */
            background-color: white; /* White background for the form */
            border-radius: 8px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        form {
            display: flex;
            flex-direction: column; /* Stack form elements vertically */
        }

        label {
            margin-bottom: 5px; /* Space between label and input */
            font-weight: bold; /* Bold labels */
        }

        input[type="text"],
        input[type="number"],
        textarea {
            margin-bottom: 15px; /* Space between inputs */
            padding: 10px; /* Padding inside inputs */
            border: 1px solid #ccc; /* Light gray border */
            border-radius: 4px; /* Rounded corners */
        }

        input[type="submit"] {
            background-color: #8B4513; /* SaddleBrown background */
            color: white; /* White text */
            border: none; /* No border */
            padding: 10px; /* Padding inside button */
            border-radius: 4px; /* Rounded corners */
            cursor: pointer; /* Pointer cursor on hover */
        }

        input[type="submit"]:hover {
            background-color: #A0522D; /* Darker brown on hover */
        }

        .message {
            margin: 20px 0; /* Space around messages */
            padding: 10px; /* Padding inside message box */
            border: 1px solid #ccc; /* Light gray border */
            border-radius: 4px; /* Rounded corners */
            background-color: #f9f9f9; /* Light gray background */
        }
    </style>
</head>
<body>
    <header>
        <h1>Shopkeeper Dashboard</h1>
        <div class="button-container">
            <a href="products.php" class="btn">View Books</a>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </header>
    <div class="container">
        <?php if ($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="book_name">Book Name:</label>
            <input type="text" name="book_name" id="book_name" required>

            <label for="author">Author:</label>
            <input type="text" name="author" id="author" required>

            <label for="edition">Edition:</label>
            <input type="text" name="edition" id="edition" required>

            <label for="price">Price:</label>
            <input type="number" name="price" id="price" required step="0.01">

            <label for="stock_amount">Stock Amount:</label>
            <input type="number" name="stock_amount" id="stock_amount" required>

            <label for="category_id">Category ID:</label>
            <input type="number" name="category_id" id="category_id" required>

            <label for="review">Review:</label>
            <textarea name="review" id="review" rows="4" required></textarea>

            <label for="description">Description:</label>
            <textarea name="description" id="description" rows="4" required></textarea>

            <label for="image_upload">Upload Image:</label>
            <input type="file" name="image_upload" id="image_upload" accept="image/*" required>

            <input type="submit" value="Add Book">
        </form>
    </div>
</body>
</html>