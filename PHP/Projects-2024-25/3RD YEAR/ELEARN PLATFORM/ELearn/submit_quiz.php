<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check if quiz_id and answers are set
if (!isset($_POST['quiz_id']) || !isset($_POST['answers'])) {
    echo "Invalid submission.";
    exit;
}

$quiz_id = $_POST['quiz_id'];
$submitted_answers = $_POST['answers']; // This should now be an array

// Initialize a message variable
$message = "";

// Check if any questions were answered
if (empty($submitted_answers)) {
    $message = "<p style='color: red;'>All questions must be answered before submitting the quiz.</p>";
}

// Fetch the correct answers from the database
$stmt = $pdo->prepare("
    SELECT q.id AS question_id, o.id AS option_id 
    FROM questions q 
    JOIN options o ON q.id = o.question_id 
    WHERE q.quiz_id = ? AND o.is_correct = 1
");
$stmt->execute([$quiz_id]);
$correct_answers = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // Fetch as question_id => correct_option_id

$score = 0;
$total_questions = count($correct_answers);

// Evaluate the submitted answers
foreach ($submitted_answers as $question_id => $submitted_answer) {
    if (isset($correct_answers[$question_id]) && $correct_answers[$question_id] == $submitted_answer) {
        $score++;
    }
}

// Calculate the percentage score
$percentage_score = ($total_questions > 0) ? ($score / $total_questions) * 100 : 0; // Prevent division by zero

// Store the result in the database (optional)
$stmt = $pdo->prepare("INSERT INTO results (user_id, quiz_id, score) VALUES (?, ?, ?)");
$stmt->execute([$_SESSION['user_id'], $quiz_id, $score]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Result</title>
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f8ff; /* Pastel blue background */
            color: #000000; /* Black text color */
            line-height: 1.6; /* Improved line height for readability */
        }

        header {
            background-color: rgb(76, 125, 175); /* Header color */
            color: white; /* White text color */
            padding: 20px; /* Padding for header */
            text-align: center; /* Center align text */
        }

        .container {
            max-width: 800px; /* Max width for the container */
            margin: 20px auto; /* Center the container */
            padding: 20px;
            background-color: #ffffff; /* White background for the container */
            border-radius: 5px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        h2, h3 {
            color: rgb(76, 125, 175); /* Blue color for headings */
            margin-bottom: 10px; /* Space below headings */
        }

        canvas {
            max-width: 300px; /* Set a maximum width for the canvas */
            height: 300px; /* Set a fixed height for the canvas */
            margin: 0 auto; /* Center the canvas */
        }

        .result {
            text-align: center; /* Center align result text */
        }

        a {
            display: block;
            margin-top: 20px;
            text-decoration: none;
            color: rgb(76, 125, 175); /* Color for links */
            text-align: center; /* Center align link */
        }

        a:hover {
            text-decoration: underline; /* Underline on hover */
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<header>
    <h1>Quiz Result</h1>
</header>

<div class="container result">
    <h2>Your Score: <?php echo $score; ?> out of <?php echo $total_questions; ?></h2>
    <h3>Percentage: <?php echo round($percentage_score, 2); ?>%</h3>
    <canvas id="scoreChart"></canvas>
    <a href="student_dashboard.php">Back to Home</a>
</div>

<script>
    const ctx = document.getElementById('scoreChart').getContext('2d');
    const percentageScore = <?php echo round($percentage_score, 2); ?>;
    const chart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Correct Answers', 'Incorrect Answers'],
            datasets: [{
                label: 'Quiz Results',
                data: [percentageScore, 100 - percentageScore],
                backgroundColor: ['#4CAF50', '#F44336'], // Green for correct, red for incorrect
                borderColor: '#ffffff',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Quiz Performance'
                }
            }
        }
    });
</script>

</body>
</html>