<?php
session_start();
include 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirect to login if not logged in
    exit();
}

// Check if a course_id is provided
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course['title']); ?> - Course Contents</title>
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
            padding: 15px 20px;
            border-radius: 0 0 8px 8px; /* Rounded bottom corners */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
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

        .course-details {
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 30px; /* Increased padding for better spacing */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 800px; /* Limit the width of the course details */
            margin: auto; /* Center the course details */
            line-height: 1.6; /* Improve line height for readability */
        }

        h2 {
            color: rgb(76, 125, 175); /* Title color */
            margin-bottom: 15px; /* Space below the title */
            font-size: 24px; /* Increase font size for the title */
        }

        p {
            margin-bottom: 15px; /* Space below paragraphs */
            font-size: 16px; /* Set a comfortable font size */
        }

        .button {
            display: inline-block;
            padding: 10px 15px;
            background-color: rgb(76, 125, 175); /* Button color */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px; /* Space above the button */
            transition: background-color 0.3s; /* Smooth transition for hover effect */
        }

        .button:hover {
            background-color: rgb(48, 114, 179); /* Darker button on hover */
        }

        iframe {
            width: 100%;
            height: 600px; /* Set height for the PDF viewer */
            border: none; /* Remove border */
            margin-top: 20px; /* Space above the iframe */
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
        <div class="course-details">
            <h2><?php echo htmlspecialchars($course['title']); ?></h2>
            <p><strong>Description:</strong> <?php echo htmlspecialchars($course['description']); ?></p>
            <p><strong>Author:</strong> <?php echo htmlspecialchars($course['author']); ?></p>
            <p><strong>Content:</strong></p>
            <iframe src="uploads/<?php echo htmlspecialchars($course['content']); ?>" allowfullscreen></iframe> <!-- Display PDF -->
            <a href="<?php echo $_SESSION['role'] === 'educator' ? 'staff_dashboard.php' : 'student_dashboard.php'; ?>" class="button">Back to Home</a> <!-- Conditional redirect -->
        </div>
    </main>
</body>
</html>