<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
include 'config/db.php';

// Fetch categories
$cats_result = $conn->query("SELECT * FROM pass_categories");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_id = $_POST['category'];
    $source = $_POST['source'];
    $destination = $_POST['destination'];
    $user_id = $_SESSION['user_id'];
    
    // Handle File Upload
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true); 
    
    $file_name = time() . '_' . basename($_FILES["document"]["name"]);
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;
    
    if(isset($_POST["submit"])) {
        $check = getimagesize($_FILES["document"]["tmp_name"]);
        $uploadOk = ($check !== false) ? 1 : 0;
    }

    if ($uploadOk && move_uploaded_file($_FILES["document"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO passes (user_id, category_id, source, destination, document_path, status, pass_id) VALUES (?, ?, ?, ?, ?, 'pending', ?)");
        $temp_ref = 'REQ-' . strtoupper(substr(md5(time()), 0, 6));
        $stmt->bind_param("isssss", $user_id, $category_id, $source, $destination, $target_file, $temp_ref);
        
        if ($stmt->execute()) {
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Database Error: " . $conn->error;
        }
    } else {
        $error = "Sorry, there was an error uploading your file.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply Pass - Online Public Transport Pass System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                Online Public Transport Pass System
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item">
                    <i data-lucide="ticket" size="20"></i> My Passes
                </a>
                <a href="apply_pass.php" class="nav-item active">
                    <i data-lucide="plus-circle" size="20"></i> Apply New
                </a>
                <a href="profile.php" class="nav-item">
                    <i data-lucide="user" size="20"></i> Profile
                </a>
            </nav>
        </div>

        <div class="main-wrapper">
            <div class="top-navbar">
                <div style="font-weight: 600;">Apply for New Pass</div>
                <a href="logout.php" class="btn btn-secondary" style="font-size:0.85rem;">Logout</a>
            </div>

            <div class="content-area" style="display: flex; justify-content: center; align-items: flex-start;">
                
                <div class="card" style="width: 100%; max-width: 900px;"> <!-- Centered and wider -->
                    <h2 class="page-title" style="margin-bottom: 2rem; text-align: center;">New Application</h2>
                    
                    <?php if(isset($error)): ?>
                        <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: var(--radius); margin-bottom: 1.5rem;">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label class="form-label">Select Pass Category</label>
                            <select name="category" class="form-control" required style="appearance: auto;">
                                <option value="" disabled selected>Choose a category...</option>
                                <?php while($row = $cats_result->fetch_assoc()): ?>
                                    <option value="<?php echo $row['id']; ?>">
                                        <?php echo $row['name']; ?> - ₹<?php echo number_format($row['price'], 2); ?> (<?php echo $row['validity_days']; ?> days)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                            <div class="form-group">
                                <label class="form-label">From Station</label>
                                <input type="text" name="source" class="form-control" placeholder="Source" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">To Station</label>
                                <input type="text" name="destination" class="form-control" placeholder="Destination" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Identity Proof Upload</label>
                            <div style="border: 2px dashed #059669; background: #f0fdf4; border-radius: var(--radius); padding: 2rem; text-align: center; cursor: pointer; transition: all 0.2s;" onclick="document.getElementById('file-upload').click()" onmouseover="this.style.background='#d1fae5'" onmouseout="this.style.background='#f0fdf4'">
                                <input type="file" name="document" required id="file-upload" style="display: none;" onchange="updateFileName(this)">
                                <i data-lucide="upload-cloud" size="32" style="color: #059669; margin-bottom: 0.5rem;"></i>
                                <p style="font-weight: 500; margin-bottom: 0.25rem; color: #064e3b;">Click to upload document</p>
                                <p id="file-name" style="font-size: 0.8rem; color: #047857;">PDF, JPG, PNG (Max 5MB)</p>
                            </div>
                        </div>

                        <div style="margin-top: 2rem;">
                            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 1rem;">Submit Application</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        lucide.createIcons();
        function updateFileName(input) {
            const fileNameSpan = document.getElementById('file-name');
            if(input.files && input.files.length > 0) {
                fileNameSpan.textContent = "Selected: " + input.files[0].name;
                fileNameSpan.style.color = "#059669";
                fileNameSpan.style.fontWeight = "bold";
            }
        }
    </script>
</body>
</html>
