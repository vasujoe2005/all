<?php
session_start();
include 'db.php';

// Check if course_id is provided
if (!isset($_GET['course_id'])) {
    header('Location: index.php'); // Redirect to index if no course ID is provided
    exit();
}

// Fetch course details along with the instructor's name
$course_id = $_GET['course_id'];
$stmt = $pdo->prepare("
    SELECT courses.*, users.username AS instructor_name 
    FROM courses 
    LEFT JOIN users ON courses.educator_id = users.id 
    WHERE courses.id = ?
");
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
    <title><?php echo htmlspecialchars($course['title']); ?> - Course Details</title>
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

        .course-details {
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 15px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: rgb(76, 125, 175); /* Blue color for headings */
        }

        .button {
            display: inline-block;
            padding: 10px 15px;
            background-color: rgb(76, 125, 175); /* Blue button */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }

        .button:hover {
            background-color: rgb(48, 114, 179); /* Darker blue on hover */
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
            <p><strong>Instructor:</strong> <?php echo htmlspecialchars($course['instructor_name'] ?? 'N/A'); ?></p> <!-- Use instructor name -->
            <a href="enroll.php?course_id=<?php echo $course['id']; ?>" class="button">Enroll in this Course</a>
        </div>
    </main>
</body>
</html>