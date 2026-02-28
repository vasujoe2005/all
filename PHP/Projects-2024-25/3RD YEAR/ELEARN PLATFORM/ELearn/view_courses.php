<?php
session_start();
include 'db.php';

// Check if the user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php'); // Redirect to login if not logged in
    exit();
}

// Fetch all courses
$stmt = $pdo->prepare("SELECT * FROM courses");
$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Courses</title>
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
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: rgb(76, 125, 175);
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1; /* Light gray on row hover */
        }

        a {
            color: rgb(76, 125, 175); /* Link color */
            text-decoration: none;
            padding: 5px 10px;
            border: 1px solid rgb(76, 125, 175);
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s;
        }

        a:hover {
            background-color: rgb(76, 125, 175); /* Button color on hover */
            color: white; /* Change text color on hover */
        }

        @media (max-width: 768px) {
            table {
                font-size: 14px; /* Smaller font size on smaller screens */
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
        <h2>Available Courses</h2>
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
                            <td>
                                <a href="enroll.php?course_id=<?php echo $course['id']; ?>">Enroll</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No courses available at the moment.</p>
        <?php endif; ?>
    </main>
</body>
</html>