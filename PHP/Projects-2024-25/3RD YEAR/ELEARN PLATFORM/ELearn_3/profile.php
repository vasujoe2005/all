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
    JOIN results qr ON c.id = qr.quiz_id
    WHERE qr.user_id = ?
");
$stmt->execute([$student_id]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch quiz scores for the student
$stmt = $pdo->prepare("
    SELECT quizzes.title, results.score 
    FROM results 
    JOIN quizzes ON results.quiz_id = quizzes.id 
    WHERE results.user_id = ?
");
$stmt->execute([$student_id]);
$quiz_scores = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Profile</title>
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

        .course-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .course {
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 15px;
            width: calc(33.333% - 20px); /* Three items per row */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .course:hover {
            transform: scale(1.02); /* Slightly enlarge on hover */
        }

        .course h3 {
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            background-color: rgb(255, 255, 255);

            padding: 10px;
            text-align: left;
        }

        th {
            background-color: rgb(76, 125, 175);
            color: white;
        }

        @media (max-width: 768px) {
            .course {
                width: calc(50% - 20px); /* Two items per row on smaller screens */
            }
        }

        @media (max-width: 480px) {
            .course {
                width: 100%; /* One item per row on very small screens */
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-left">
            <h1>E-Learning Platform</h1>
        </div>
        <div class="header-right">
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
            <h2>Your Quiz Scores</h2>
            <?php if (count($quiz_scores) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Quiz Title</th>
                            <th>Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($quiz_scores as $quiz): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($quiz['title']); ?></td>
                                <td><?php echo htmlspecialchars($quiz['score']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>You have not taken any quizzes yet.</p>
            <?php endif; ?>
            
        <a href="student_dashboard.php" class="button">Back To Dashboard</a>

        
        </div>
    </main>
</body>
</html>