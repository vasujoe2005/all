<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';
$user_id = $_SESSION['user_id'];

// Check membership status
$sql = "SELECT * FROM memberships WHERE user_id='$user_id'";
$result = $conn->query($sql);
$membership = $result->fetch_assoc();
$status = $membership ? $membership['status'] : 'none';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TVK Portal</title>
    <style>
/* Government Website Inspired Styles */

/* General Styles */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f8f9fa;
    color: #212529;
    line-height: 1.6;
    font-size: 16px;
}

header {
    background-color: #1c5d99; /* Dark blue for government feel */
    color: white;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.logo {
    display: flex;
    align-items: center;
}

.logo img {
    width: 60px;
    height: 60px;
    margin-right: 15px;
    border-radius: 4px;
}

.logo h1 {
    margin: 0;
    font-size: 1.5em;
    font-weight: 600;
}

.login-btn, .back-btn, .logout-btn {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 4px;
    font-weight: 500;
    transition: background-color 0.3s ease;
}

.login-btn:hover, .back-btn:hover, .logout-btn:hover {
    background-color: #0056b3;
}

main {
    padding: 30px 20px;
    max-width: 1200px;
    margin: 0 auto;
    flex: 1;
}

/* Typography */
h1, h2, h3, h4, h5, h6 {
    font-weight: 600;
    margin-bottom: 1rem;
    color: #1c5d99;
}

h1 { font-size: 2.5em; }
h2 { font-size: 2em; }
h3 { font-size: 1.75em; }
h4 { font-size: 1.5em; }
h5 { font-size: 1.25em; }
h6 { font-size: 1em; }

p {
    margin-bottom: 1rem;
}

/* Dashboard */
.tabs {
    display: flex;
    margin-bottom: 20px;
    border-bottom: 2px solid #dee2e6;
}

.tab {
    padding: 12px 24px;
    background-color: #f8f9fa;
    cursor: pointer;
    border-radius: 4px 4px 0 0;
    font-weight: 500;
    color: #6c757d;
    transition: all 0.3s ease;
    border: none;
}

.tab:hover {
    background-color: #e9ecef;
}

.tab.active {
    background-color: #1c5d99;
    color: white;
}

.tab-content {
    display: none;
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-top: 20px;
}

.tab-content.active {
    display: block;
}

/* Button Styles */
button {
    background-color: #1c5d99;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 500;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #15406a;
}

/* Accessibility */
@media (max-width: 768px) {
    header {
        flex-direction: column;
        text-align: center;
    }

    .logo h1 {
        font-size: 1.2em;
        margin-top: 10px;
    }

    main {
        padding: 20px 10px;
    }

    .tabs {
        flex-direction: column;
    }
}

/* Focus styles for accessibility */
button:focus, a:focus, input:focus, select:focus, textarea:focus {
    outline: 2px solid #1c5d99;
    outline-offset: 2px;
}
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="https://m.media-amazon.com/images/I/41Ewz9+JIrL.jpg" alt="TVK Logo">
            <h1 style="color: white;">POLITICAL MEMBERSHIP PORTAL</h1>

        </div>
        <a href="logout.php" class="logout-btn">Logout</a>
    </header>
    <main>
        <h2>Welcome to Your Dashboard</h2>
        <div class="tabs">
            <button class="tab active" onclick="openTab('apply')">Apply for Membership</button>
            <button class="tab" onclick="window.location.href='view_card.php'">View Membership Card</button>
        </div>
        <div id="apply" class="tab-content active">
            <?php if ($status == 'none'): ?>
                <p>You haven't applied for membership yet.</p>
                <a href="apply_membership.php">Apply Now</a>
            <?php elseif ($status == 'pending'): ?>
                <p>Your application is under progress.</p>
            <?php elseif ($status == 'approved'): ?>
                <p>Your application has been accepted. <a href="view_card.php">View Membership Card</a></p>
            <?php elseif ($status == 'rejected'): ?>
                <p>Your application was rejected. Reason: <?php echo $membership['reason_rejection']; ?></p>
            <?php endif; ?>
        </div>

    </main>
    <script>
        function openTab(tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tab");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "block";
            event.currentTarget.className += " active";
        }
    </script>
</body>
</html>
