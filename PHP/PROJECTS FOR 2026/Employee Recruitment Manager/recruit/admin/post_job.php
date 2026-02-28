<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db_connect.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $requirements = $conn->real_escape_string($_POST['requirements']);
    $salary = $conn->real_escape_string($_POST['salary']);
    $location = $conn->real_escape_string($_POST['location']);
    $type = $conn->real_escape_string($_POST['type']);
    $posted_by = $_SESSION['user_id'];

    $sql = "INSERT INTO jobs (title, description, requirements, salary, location, type, posted_by) 
            VALUES ('$title', '$description', '$requirements', '$salary', '$location', '$type', '$posted_by')";

    if ($conn->query($sql)) {
        $success = "Job posted successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>
<?php include '../includes/header.php'; ?>

<section class="section">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <a href="dashboard.php" style="text-decoration: none; color: var(--text-muted); margin-bottom: 1rem; display: inline-block;">
                &larr; Back to Dashboard
            </a>
            
            <div class="glass-panel" style="padding: 2.5rem;">
                <h2 style="margin-bottom: 2rem;">Post a New Job</h2>

                <?php if($success): ?>
                    <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Job Title</label>
                        <input type="text" name="title" required class="form-control" placeholder="e.g. Senior Software Engineer">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" required class="form-control" placeholder="e.g. Remote, New York">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Job Type</label>
                            <select name="type" class="form-control">
                                <option value="Full-time">Full-time</option>
                                <option value="Part-time">Part-time</option>
                                <option value="Contract">Contract</option>
                                <option value="Internship">Internship</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Salary Range</label>
                        <input type="text" name="salary" placeholder="e.g. ₹80,000 - ₹100,000" class="form-control">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Job Description</label>
                        <textarea name="description" rows="5" required class="form-control" placeholder="Describe the role responsibilities..."></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Requirements</label>
                        <textarea name="requirements" rows="4" required class="form-control" placeholder="List skills and qualifications..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="padding: 1rem 2rem;">Publish Job</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
