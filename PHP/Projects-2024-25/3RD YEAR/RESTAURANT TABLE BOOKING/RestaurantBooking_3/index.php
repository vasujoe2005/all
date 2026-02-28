<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Lora', serif;
            margin: 0;
            padding: 0;
            height: 100vh; /* Full height for the body */
            overflow: hidden; /* Prevent scrolling */
        }
        .hero-section {
            background: url('https://dynamic-media-cdn.tripadvisor.com/media/photo-o/0b/74/49/bb/bazaar.jpg?w=600&h=-1&s=1') no-repeat center center fixed; /* Background image */
            background-size: cover; /* Cover the entire section */
            height: 100vh; /* Full height */
            display: flex;
            align-items: center;
            justify-content: center;
            color:  #A52A2A;
            text-align: center;
        }
        .hero-content {
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.52); /* Semi-transparent white */
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        }
        .btn-reservation {
            font-size: 1.5rem;
            padding: 15px 50px;
            margin-top: 20px;
            background-color: #8B0000; /* Dark red */
            border: none;
            transition: background-color 0.3s ease;
        }
        .btn-reservation:hover {
            background-color: #A52A2A; /* Brown on hover */
        }
        h1, p {
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.7); /* Text shadow for better readability */
        }
        .btn-admin {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color:#8B0000; /* Bootstrap primary color */
            color: white;
        }
    </style>
    <script>
        function checkAdminPassword() {
            const password = prompt("Enter admin password:");
            if (password === "123") {
                window.location.href = "admin_dashboard.php"; // Redirect to admin dashboard
            } else {
                alert("Access denied.");
            }
        }
    </script>
</head>
<body>
    <button class="btn btn-admin" onclick="checkAdminPassword()">Admin</button>
    <div class="hero-section">
        <div class="hero-content">
            <h1 class="display-4 mb-4">Restaurant Table Booking System</h1>
            <a href="tables.php" class="btn btn-primary btn-reservation">Make Reservation</a>
        </div>
    </div>
</body>
</html>