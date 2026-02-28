<?php
session_start();
include 'db.php';

// Check if the user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php'); // Redirect to login if not logged in
    exit();
}

// Fetch enrolled courses for the student
$student_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("
    SELECT c.* FROM courses c
    JOIN enrollments e ON c.id = e.course_id
    WHERE e.user_id = ?
");
$stmt->execute([$student_id]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch available quizzes
$stmt = $pdo->prepare("
    SELECT quizzes.*, users.username AS creator_name 
    FROM quizzes 
    LEFT JOIN users ON quizzes.created_by = users.id
");
$stmt->execute();
$quizzes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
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
            transition: background-color 0.3s;
        }

        .header-right a:hover {
            background-color: rgb(48, 114, 179); /* Darker button color on hover */
        }

        main {
            padding: 20px;
        }

        h2 {
            color: #333;
            margin-bottom: 10px;
        }

        .section {
            margin-bottom: 40px;
        }

        .course-container, .quiz-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .course, .quiz {
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 15px;
            width: calc(33.333% - 20px); /* Three items per row */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .course:hover, .quiz:hover {
            transform: scale(1.02); /* Slightly enlarge on hover */
        }

        .course h3, .quiz h3 {
            margin: 0 0 10px;
            color: rgb(76, 125, 175); /* Title color */
        }

        .button {
            display: inline-block;
            padding: 10px 15px;
            background-color: rgb(76, 125, 175); /* Button color */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
            transition: background-color 0.3s;
        }

        .button:hover {
            background-color: rgb(48, 114, 179); /* Darker button on hover */
        }

        @media (max-width: 768px) {
            .course, .quiz {
                width: calc(50% - 20px); /* Two items per row on smaller screens */
            }
        }

        @media (max-width: 480px) {
            .course, .quiz {
                width: 100%; /* One item per row on very small screens */
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-left">
            <h1>E-Learning Platform With Real-Time Quiz And Grading</h1>
        </div>
        <div class="header-right">
            <a href="view_courses.php">View Courses</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </div>
    </header>

    <main>
        <div class="section">
            <h2>Your Enrolled Courses</h2>
            <div class="course-container">
                <?php if (count($courses) > 0): ?>
                    <?php foreach ($courses as $course): ?>
                        <div class="course">
                            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                            <p><strong>Description:</strong> <?php echo htmlspecialchars($course['description']); ?></p>
                            <p><strong>Author:</strong> <?php echo htmlspecialchars($course['author']); ?></p>
                            <a href="view_course_contents.php?course_id=<?php echo $course['id']; ?>" class="button">View Course</a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>You are not enrolled in any courses. Please contact your educator.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="section">
            <h2>Available Quizzes</h2>
            <div class="quiz-container">
                <?php if (count($quizzes) > 0): ?>
                    <?php foreach ($quizzes as $quiz): ?>
                        <div class="quiz">
                            <h3><?php echo htmlspecialchars($quiz['title']); ?></h3>
                            <p><strong>Created by:</strong> <?php echo htmlspecialchars($quiz['creator_name']); ?></p>
                            <a href="take_quiz.php?quiz_id=<?php echo $quiz['id']; ?>" class="button">Take Quiz</a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No quizzes available at the moment.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>