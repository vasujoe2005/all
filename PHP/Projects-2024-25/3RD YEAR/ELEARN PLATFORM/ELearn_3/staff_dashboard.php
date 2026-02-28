<?php
session_start();
include 'db.php';

// Check if the user is logged in and is an educator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'educator') {
    header('Location: login.php'); // Redirect to login if not logged in
    exit();
}

// Fetch educator's courses
$educator_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM courses WHERE educator_id = ?");
$stmt->execute([$educator_id]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff; /* Pastel blue background */
            color: #333;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: rgb(76, 125, 175); /* Header color */
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between; /* Space between items */
            align-items: center; /* Center items vertically */
            border-radius: 8px 8px 0 0; /* Rounded top corners */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        nav ul {
            list-style-type: none;
            padding: 0;
        }
        nav ul li {
            display: inline; /* Display links inline */
            margin: 0 15px; /* Space between links */
        }
        nav ul li a {
            color: white;
            text-decoration: none;
        }
        nav ul li a:hover {
            text-decoration: underline; /* Underline on hover */
        }
        .button-container {
            display: flex;
            justify-content: center; /* Center buttons */
            margin: 20px 0; /* Space above and below */
        }
        .button {
            background-color: rgb(76, 125, 175); /* Button color */
            color: white;
            border: none;
            padding: 15px 20px; /* Padding for the button */
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
            margin: 0 10px; /* Space between buttons */
            text-decoration: none; /* Remove underline */
            transition: background-color 0.3s; /* Smooth transition */
        }
        .button:hover {
            background-color: rgb(48, 114, 179); /* Darker blue on hover */
        }
        main {
            padding: 20px;
            text-align: center;
        }
        h2 {
            color: rgb(76, 125, 175); /* Blue color */
            margin-bottom: 20px;
        }
        .container {
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin: 20px auto;
            max-width: 800px; /* Limit the width of the container */
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid rgb(76, 125, 175); /* Blue border */
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2; /* Light gray for header */
        }
        a {
            color: rgb(76, 125, 175); /* Blue color */
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline; /* Underline on hover */
        }
        .action-links a {
            margin-right: 10px; /* Space between action links */
        }
    </style>
</head>
<body>
    <header>
        <h1>Staff Dashboard</h1>
        <nav>
            <a href="logout.php" style="color:white;">Logout</a>
        </nav>
    </header>

    <div class="button-container">
        <a href="create_course.php" class="button">Create Course</a>
        <a href="quiz.php" class="button">Create Quiz</a>
    </div>

    <main>
        <div class="container">
            <h2>Your Courses</h2>
            <?php if (count($courses) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Course ID</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($courses as $course): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($course['id']); ?></td>
                                <td><?php echo htmlspecialchars($course['title']); ?></td>
                                <td><?php echo htmlspecialchars($course['description']); ?></td>
                                <td class="action-links">
                                    <a href="edit_course.php?course_id=<?php echo $course['id']; ?>">Edit</a>
                                    <a href="delete_course.php?course_id=<?php echo $course['id']; ?>">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No courses found. Please create a course.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>