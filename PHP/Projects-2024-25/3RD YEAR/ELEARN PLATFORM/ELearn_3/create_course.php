<?php
session_start();
include 'db.php';

$success_message = ""; // Initialize success message variable

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $description = $_POST['description'];
    $file_name = $_POST['content_file']; // Get the file name from input

    // Insert into the database
    $educator_id = $_SESSION['user_id']; // Use the logged-in educator's ID
    $stmt = $pdo->prepare("INSERT INTO courses (title, author, description, content, educator_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $author, $description, $file_name, $educator_id]);

    // Set success message in session
    $_SESSION['success_message'] = "Course created successfully!";
    header("Location: create_course.php"); // Redirect to the same page to show the message
    exit;
}

// Check if there is a success message in the session
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']); // Clear the message after displaying
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Course</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff; /* Pastel blue background */
            color: #333; /* Dark text color */
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #ffffff; /* White background for the form */
            border-radius: 8px; /* Rounded corners */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
            padding: 20px;
            max-width: 600px; /* Max width for the container */
            margin: auto; /* Center the container */
        }
        h2 {
            color: rgb(76, 125, 175); /* Blue color for headings */
            margin-bottom: 20px; /* Space below headings */
        }
        label {
            display: block; /* Block display for labels */
            margin: 10px 0 5px; /* Spacing for labels */
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0; /* Margin for inputs */
            border: 1px solid #ccc; /* Light border */
            border-radius: 4px; /* Rounded corners */
            box-sizing: border-box; /* Include padding in width */
        }
        input[type="submit"] {
            background-color: rgb(76, 125, 175); /* Blue background for buttons */
            color: white; /* White text */
            border: none;
            padding: 10px;
            border-radius: 4px; /* Rounded corners */
            cursor: pointer;
            width: 100%; /* Full width button */
            transition: background-color 0.3s; /* Smooth transition */
        }
        input[type="submit"]:hover {
            background-color: rgb(48, 114, 179); /* Darker blue on hover */
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: rgb(76, 125, 175); /* Blue color for the link */
        }
        .back-link:hover {
            text-decoration: underline; /* Underline on hover */
        }
    </style>
    <script>
        // Function to show success message
        function showSuccessMessage(message) {
            alert(message);
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>Create a New Course</h2>
        <form method="POST">
            <label for="title">Course Title:</label>
            <input type="text" id="title" name="title" required>

            <label for="author">Author:</label>
            <input type="text" id="author" name="author" required>

            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="4" required></textarea>

            <label for="content_file">Content File Name:</label>
            <input type="text" id="content_file" name="content_file" placeholder="Enter the file name (e.g., content.pdf)" required>

            <input type="submit" value="Create Course">
        </form>
        <a href="staff_dashboard.php" class="back-link">Back to Home</a>
    </div>

    <script>
        // Show success message if it exists
        <?php if ($success_message): ?>
            showSuccessMessage('<?php echo addslashes($success_message); ?>');
        <?php endif; ?>
    </script>
</body>
</html>