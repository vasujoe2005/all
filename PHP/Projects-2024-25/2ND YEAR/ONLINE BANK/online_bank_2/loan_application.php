<?php
session_start();
require_once 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$query = "SELECT * FROM users WHERE user_id = ?";
$stmt = executeQuery($conn, $query, 'i', [$user_id]);
$user = $stmt->get_result()->fetch_assoc();

// Fetch loan types
$loan_types_query = "SELECT * FROM loan_types";
$loan_types_result = $conn->query($loan_types_query);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $loan_type_id = $_POST['loan_type'];
    $loan_amount = $_POST['loan_amount'];
    $tenure = $_POST['tenure'];
    $aadhar_number = $_POST['aadhar_number'];
    $cibil_score = $_POST['cibil_score'];
    $nominee = $_POST['nominee'];

    // Check if user already has an active loan
    $active_loan_check = "SELECT * FROM loans WHERE user_id = ? AND status IN ('PENDING', 'ACTIVE')";
    $stmt = executeQuery($conn, $active_loan_check, 'i', [$user_id]);
    $existing_loans = $stmt->get_result();

    if ($existing_loans->num_rows > 0) {
        $error = "You already have an active or pending loan.";
    } else {
        // Calculate monthly installment (simple interest)
        $loan_type = $conn->query("SELECT interest_rate FROM loan_types WHERE loan_type_id = $loan_type_id")->fetch_assoc();
        $monthly_rate = $loan_type['interest_rate'] / 12 / 100;
        $monthly_installment = $loan_amount * ($monthly_rate * pow(1 + $monthly_rate, $tenure)) / (pow(1 + $monthly_rate, $tenure) - 1);

        // Calculate total amount payable
        $total_amount_payable = $monthly_installment * $tenure;

        // Set remaining balance to total amount payable (no first installment paid)
        $remaining_balance = $total_amount_payable;

        $insert_query = "INSERT INTO loans (user_id, loan_type_id, amount, tenure, monthly_installment, total_amount_payable, remaining_balance, status, start_date) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, 'PENDING', CURRENT_DATE)";
        $stmt = executeQuery($conn, $insert_query, 'iiddddi', [
            $user_id, $loan_type_id, $loan_amount, $tenure, $monthly_installment, $total_amount_payable, $remaining_balance
        ]);

        if ($stmt) {
            $success = "Loan application submitted successfully! Total Amount Payable: " . number_format($total_amount_payable, 2) . ".";
        } else {
            $error = "Error submitting loan application.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Loan Application</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a2e; /* Dark blue background */
            color: #eaeaea; /* Light text color */
        }

        .loan-application-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #16213e; /* Darker blue for the container */
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        h2 {
            color: #d5006d; /* Pink color */
        }

        label {
            display: block;
            margin: 10px 0 5px;
        }

        input[type="number"], input[type="text"], select {
            width: calc(100% - 22px);
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #0f3460; /* Darker blue for input fields */
            color: #eaeaea; /* Light text color for input fields */
        }

        input[type="text"]::placeholder, input[type="number"]::placeholder {
            color: #eaeaea; /* Light placeholder text */
        }

        button {
            background-color: #d5006d; /* Pink color */
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background-color: #ff6f61; /* Lighter pink */
        }

        .error {
            color: #ff4d4d; /* Red color for error messages */
            margin-bottom: 10px;
        }

        .success {
            color: #4caf50; /* Green color for success messages */
            margin-bottom: 10px;
        }

        .back-button {
            background-color: #007bff; /* Blue color */
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-top: 20px;
            width: 19%;
        }

        .back-button:hover {
            background-color: #0056b3; /* Darker blue */
        }
    </style>
</head>
<body>
    <div class="loan-application-container">
        <h2>Loan Application</h2>
        <?php 
        if(isset($error)) echo "<p class='error'>$error</p>"; 
        if(isset($success)) echo "<p class='success'>$success</p>"; 
        ?>
        <form method="post">
            <label>Loan Type</label>
            <select name="loan_type" required>
                <?php while($type = $loan_types_result->fetch_assoc()): ?>
                    <option value="<?php echo $type['loan_type_id']; ?>">
                        <?php echo $type['name'] . " (" . $type['interest_rate'] . "%)"; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Loan Amount</label>
            <input type="number" name="loan_amount" required>

            <label>Tenure (Months)</label>
            <select name="tenure" required>
                <?php for($i = 6; $i <= 60; $i += 6): ?>
                    <option value="<?php echo $i; ?>"><?php echo $i; ?> Months</option>
                <?php endfor; ?>
            </select>

            <label>Aadhar Number</label>
            <input type="text" name="aadhar_number" required >

            <label>CIBIL Score</label>
            <input type="number" name="cibil_score" required>

            <label>Nominee</label>
            <input type="text" name="nominee" required>

            <button type="submit">Submit Loan Application</button>
        </form>
        <a href="account_details.php" class="back-button">Back to Dashboard</a>
    </div>
</body>
</html>