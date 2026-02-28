<?php
session_start();
include 'db.php';

// Check if course_id is provided
if (!isset($_GET['course_id'])) {
    header('Location: index.php'); // Redirect to index if no course ID is provided
    exit();
}

// Fetch course ID
$course_id = $_GET['course_id'];

// Fetch course details from the database
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

// Check if course exists
if (!$course) {
    header('Location: index.php'); // Redirect if course not found
    exit();
}

// Handle form submission to update course details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $author = $_POST['author'];
    $file_name = $_POST['content_file']; // Get the file name from input

    // Update course in the database with the new file name
    $stmt = $pdo->prepare("UPDATE courses SET title = ?, description = ?, author = ?, content = ? WHERE id = ?");
    $stmt->execute([$title, $description, $author, $file_name, $course_id]);

    header('Location: view_course_contents.php?course_id=' . $course_id); // Redirect to the course view page
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - <?php echo htmlspecialchars($course['title']); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f8ff; /* Pastel blue background */
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: rgb(76, 125, 175); /* Header color */
            color: white;
            padding: 10px 20px;
        }

        .header-left h1 {
            margin: 0;
        }

        .header-right a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            padding: 10px 15px;
            background-color: rgb(76, 125, 175); /* Button color */
            border-radius: 5px;
        }

        .header-right a:hover {
            background-color: rgb(48, 114, 179); /* Darker button color on hover */
        }

        main {
            padding: 20px;
        }

        .edit-course {
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 30px; /* Increased padding for better spacing */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 800px; /* Limit the width of the edit form */
            margin: auto; /* Center the edit form */
        }

        h2 {
            color: rgb(76, 125, 175); /* Blue color for headings */
            margin-bottom: 15px; /* Space below the title */
            font-size: 24px; /* Increase font size for the title */
        }

        label {
            display: block;
            margin-bottom: 5px; /* Space below labels */
            font-weight: bold; /* Bold labels */
        }

        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px; /* Space below inputs */
            border: 1px solid #ccc;
            border-radius: 5px; /* Rounded corners */
            font-size: 16px; /* Set a comfortable font size */
        }

        button {
            padding: 10px 15px;
            background-color: rgb(76, 125, 175); /* Blue background for buttons */
            color: white; /* White text */
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%; /* Full width button */
        }

        button:hover {
            background-color: rgb(48, 114, 179); /* Darker blue on hover */
        }

        .error {
            color: red; /* Error message color */
            margin-bottom: 15px; /* Space below error messages */
        }
    </style>
</head>
<body>
    <header>
        <div class="header-left">
            <h1>E-Learning Platform</h1>
        </div>
        <div class="header-right">
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="login.php">Login</a>
                <a href="signup.php">Sign Up</a>
            <?php else: ?>
                <a href="logout.php">Logout</a>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <div class="edit-course">
            <h2>Edit Course: <?php echo htmlspecialchars($course['title']); ?></h2>
            <form action="" method="POST">
                <label for="title">Course Title:</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($course['title']); ?>" required>

                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($course['description']); ?></textarea>

                <label for="author">Author:</label>
                <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($course['author']); ?>" required>

                <label for="content_file">Content File Name:</label>
                <input type="text" id="content_file" name="content_file" value="<?php echo htmlspecialchars($course['content']); ?>" required>

                <button type="submit">Update Course</button>
            </form>
        </div>
    </main>
</body>
</html>