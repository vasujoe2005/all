<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'worker') {
    header("Location: login.php?role=worker");
    exit();
}
include 'db_connection.php';

$user_id = $_SESSION['user_id'];

// Get current user data
$stmt = $conn->prepare("SELECT name, email, phone, address FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Get worker profile if exists
$stmt = $conn->prepare("SELECT * FROM worker_profiles WHERE worker_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();

// Get all categories
$categories = $conn->query("SELECT * FROM categories ORDER BY name");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $category_id = $_POST['category_id'];
    $skills = $_POST['skills'];
    $experience = $_POST['experience'];
    $availability = $_POST['availability'];

    // Update user info
    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ?, address = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $email, $phone, $address, $user_id);
    $stmt->execute();

    // Update or insert worker profile
    if ($profile) {
        $stmt = $conn->prepare("UPDATE worker_profiles SET category_id = ?, skills = ?, experience = ?, availability = ? WHERE worker_id = ?");
        $stmt->bind_param("isssi", $category_id, $skills, $experience, $availability, $user_id);
    } else {
        $stmt = $conn->prepare("INSERT INTO worker_profiles (worker_id, category_id, skills, experience, availability) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $user_id, $category_id, $skills, $experience, $availability);
    }
    $stmt->execute();

    $_SESSION['success'] = "Profile updated successfully!";
    header("Location: worker_profile.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .profile-container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }
        .profile-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 300;
            font-size: 2rem;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }
        input, select, textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s ease;
            resize: vertical;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        textarea {
            min-height: 80px;
        }
        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: transform 0.2s ease;
            margin-top: 10px;
        }
        button:hover {
            transform: translateY(-2px);
        }
        .back-link {
            position: absolute;
            top: 20px;
            left: 20px;
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link:hover {
            color: #764ba2;
        }
        .success {
            background: #efe;
            color: #363;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            border-left: 4px solid #363;
        }
        @media (max-width: 480px) {
            .profile-container {
                margin: 20px;
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <a href="worker_dashboard.php" class="back-link">&larr; Back</a>
        <h2>Update Profile</h2>
        <?php
        if (isset($_SESSION['success'])) {
            echo '<div class="success">' . $_SESSION['success'] . '</div>';
            unset($_SESSION['success']);
        }
        ?>
        <form action="worker_profile.php" method="post">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="tel" name="phone" id="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea name="address" id="address" required><?php echo htmlspecialchars($user['address']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="category_id">Service Category</label>
                <select name="category_id" id="category_id" required>
                    <option value="">Select Category</option>
                    <?php while ($category = $categories->fetch_assoc()): ?>
                        <option value="<?php echo $category['id']; ?>" <?php echo ($profile && $profile['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="skills">Skills</label>
                <textarea name="skills" id="skills" placeholder="List your skills..."><?php echo htmlspecialchars($profile['skills'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="experience">Experience (years)</label>
                <input type="number" name="experience" id="experience" min="0" value="<?php echo htmlspecialchars($profile['experience'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="availability">Availability</label>
                <textarea name="availability" id="availability" placeholder="Describe your availability..."><?php echo htmlspecialchars($profile['availability'] ?? ''); ?></textarea>
            </div>

            <button type="submit">Update Profile</button>
        </form>
    </div>
</body>
</html>
<?php $conn->close(); ?>
