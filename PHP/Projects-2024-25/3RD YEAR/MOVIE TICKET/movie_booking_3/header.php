<?php include 'config.php'; ?>
<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Theatre Booking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Custom styles for navbar */
        .navbar {
            background-color: #9966cc; /* Amethyst purple background */
        }
        .navbar-brand {
            font-size: 2.5em; /* Increase the font size of the cinema name */
            color: #fff; /* White text color */
        }
        .navbar-brand img {
            width: 100px; /* Increase the width of the logo */
            height: auto; /* Maintain aspect ratio */
            margin-right: 10px;
        }
        .nav-link {
            color: #fff; /* White text color for links */
            font-size: 1.2em; /* Increase font size for links */
        }
        .nav-link:hover {
            color:rgb(236, 211, 246); /* Lighter shade on hover */
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <span class="navbar-brand d-flex align-items-center">
                <img src="images/logo.png" alt="Logo">
                Online Movie Ticket Booking System
            </span>
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="movie_display.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
</body>
</html>