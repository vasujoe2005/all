<?php
require '../config/db.php';
require '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $dob = sanitize($_POST['dob']);
    $gov_id = sanitize($_POST['gov_id']);
    $address = sanitize($_POST['address']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO voters (full_name, dob, gov_id, address, phone, email, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$full_name, $dob, $gov_id, $address, $phone, $email, $password]);
        setFlash("Registration successful! Please login.");
        redirect('index.php');
    } catch (PDOException $e) {
        setFlash("Registration failed: " . $e->getMessage(), "error");
    }
}

require '../includes/header.php';
?>

<div class="container" style="padding: 50px 0;">
    <div class="glass-card" style="max-width: 600px; margin: 0 auto;">
        <h2 style="text-align: center; margin-bottom: 30px;">Voter Registration</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            
            <div class="grid-2" style="gap: 20px; grid-template-columns: 1fr 1fr; margin-bottom: 20px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" class="form-control" required>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Voter ID</label>
                    <input type="text" name="gov_id" class="form-control" required placeholder="Enter Voter ID Number">
                </div>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" class="form-control" rows="2" required></textarea>
            </div>

            <div class="grid-2" style="gap: 20px; grid-template-columns: 1fr 1fr; margin-bottom: 20px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" class="form-control" required>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Register Official Account</button>
        </form>
        <p style="text-align: center; margin-top: 20px;">
            Already registered? <a href="index.php" style="color: var(--accent-color);">Login here</a>
        </p>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
