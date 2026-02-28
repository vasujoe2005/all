<?php
session_start();
require 'db.php';

if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit();
}

$order_id = $_GET['order_id'];

// Fetch order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    // If no order is found, redirect to index
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll();

// Calculate points earned (0.12% of total amount)
$points_earned = $order['total_amount'] * 0.012; // 0.12% as a decimal
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Grocery Store</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: rgb(171, 219, 166); /* Light background color for the body */
            color: #333; /* Dark text color for readability */
            font-family: 'Arial', sans-serif; /* Font family */
        }

        header {
            background: #4CAF50; /* Green background for header */
            color: #fff;
            padding: 20px 0;
            text-align: center;
        }

        h1 {
            margin: 0;
            color: #fff;
        } 
        h2 {
            margin: 0;
            color: #333;
            opacity: 0; /* Start hidden for animation */
            animation: fadeInScale 1s forwards; /* Apply animations */
        }

        @keyframes fadeInScale {
            0% {
                opacity: 0;
                transform: scale(0.5) rotate(-10deg);
            }
            50% {
                opacity: 1;
                transform: scale(1.1) rotate(5deg);
            }
            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        .container {
            max-width: 800px; /* Limit the width of the container */
            margin: 20px auto; /* Center the container */
            padding: 20px; /* Padding inside the container */
            background: #ffffff; /* White background color */
            border-radius: 5px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        .button-container {
            text-align: center; /* Center buttons */
            margin-top: 20px; /* Space above buttons */
        }

        .button-container a {
            margin: 0 10px; /* Space between buttons */
            color: #fff; /* White text for buttons */
            text-decoration: none; /* Remove underline */
            padding: 10px 15px; /* Padding for buttons */
            border-radius: 4px; /* Rounded corners */
            background: #4CAF50; /* Darker green for buttons */
            transition: background 0.3s; /* Smooth transition */
        }

        .button-container a:hover {
            background: #388e3c; /* Darker green on hover */
        }

        ul {
            list-style-type: none; /* Remove bullet points */
            padding: 0; /* Remove padding */
            color: #333; /* Dark text color for list items */
        }

        li {
            display: flex; /* Use flexbox for layout */
            justify-content: space-between; /* Space between item name and price */
            padding: 10px 0;
            border-bottom: 1px solid #ddd; /* Divider between items */
        }

        li:last-child {
            border-bottom: none; /* Remove border for the last item */
        }

        .item-price {
            font-weight: bold; /* Bold text for price */
            color: #333; /* Dark color for price */
        }

        .total-amount {
            font-size: 1.5em; /* Larger font size for total */
            font-weight: bold; /* Bold text for emphasis */
            margin-top: 20px; /* Space above total */
            text-align: right; /* Align total to the right */
        }

        footer {
            text-align: center;
            padding: 10px 0;
            background: #4CAF50; /* Green background for footer */
            color: #fff;
            position: relative;
            bottom: 0;
            width: 100%;
        }

        /* Centering the description text */
        .description {
            text-align: center; /* Center align the text */
            margin: 20px 0; /* Add some margin for spacing */
            color: #333; /* Dark text color */
        }

        /* Styles for the gift box pop-up */
        .popup {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            left: 50%; /* Center horizontally */
            top: 50%; /* Center vertically */
            transform: translate(-50%, -50%); /* Adjust for centering */
            background-color: #fff; /* White background */
            border: 2px solid #4CAF50; /* Green border */
            border-radius: 10px; /* Rounded corners */
            padding: 20px; /* Padding inside the pop-up */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); /* Shadow effect */
            z-index: 1000; /* On top of other elements */
        }

        .popup h3 {
            margin: 0; /* Remove default margin */
        }

        .popup .close {
            cursor: pointer; /* Pointer cursor for close button */
            color: #4CAF50; /* Green color */
            font-weight: bold; /* Bold text */
            float: right; /* Align to the right */
        }

        /* Styles for confetti */
        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background-color: #FFD700; /* Gold color */
            opacity: 0.8;
            animation: fall 2s forwards;
        }

        @keyframes fall {
            0% {
                transform: translateY(0);
            }
            100% {
                transform: translateY(300px); /* Fall down */
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Order Confirmation</h1>
        <div class="button-container">
            <a href="index.php" class="btn">Home</a>
            <a href="cart.php" class="btn">View Cart</a>
            <a href="profile.php" class="btn">Profile</a>
            <a href="logout.php" class="btn">Logout</a>
        </div>
    </header>

    <main>
        <div class="container">
            <h2>Thank you for your order!</h2>
            <p>Your order ID is: <strong><?php echo htmlspecialchars($order['id']); ?></strong></p>
            <h3>Order Details:</h3>
            <ul>
                <?php foreach ($order_items as $item): ?>
                    <?php
                    $stmt = $pdo->prepare("SELECT name, price FROM products WHERE id = ?");
                    $stmt->execute([$item['product_id']]);
                    $product = $stmt->fetch();
                    ?>
                    <li>
                        <span><?php echo htmlspecialchars($product['name']); ?> (x<?php echo $item['quantity']; ?>)</span>
                        <span class="item-price">₹<?php echo number_format($product['price'] * $item['quantity'], 2); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="total-amount">Total Amount: ₹<?php echo number_format($order['total_amount'], 2); ?></div>
            <p class="description">We appreciate your business and hope you enjoy your purchase!</p>
        </div>
    </main>

    <footer>
        <div>
            <p>&copy; <?php echo date("Y"); ?> Grocery Store. All rights reserved.</p>
        </div>
    </footer>

    <!-- Gift Box Pop-up -->
    <div class="popup" id="pointsPopup">
        <span class="close" onclick="closePopup()">×</span>
        <h3>Congratulations!</h3>
        <p>You have earned <strong><?php echo number_format($points_earned, 2); ?></strong> points from this purchase!</p>
    </div>

    <script>
        // Function to show the points pop-up
        function showPopup() {
            document.getElementById('pointsPopup').style.display = 'block';
            createConfetti();
        }

        // Function to close the pop-up
        function closePopup() {
            document.getElementById('pointsPopup').style.display = 'none';
        }

        // Function to create confetti
        function createConfetti() {
            const popup = document.getElementById('pointsPopup');
            for (let i = 0; i < 100; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + 'vw'; // Random horizontal position
                confetti.style.animationDelay = Math.random() * 2 + 's'; // Random delay
                document.body.appendChild(confetti);
                setTimeout(() => {
                    confetti.remove(); // Remove confetti after animation
                }, 2000);
            }
        }

        // Show the pop-up after the page loads
        window.onload = function() {
            showPopup();
        };
    </script>
</body>
</html>