<?php
require_once '../includes/db.php';
include '../includes/header.php';
include '../includes/auth_check.php';
checkAuth('volunteer');

$msg = '';
$error = '';

// Get list of events for dropdown (Only Approved Events)
$events_res = $conn->query("SELECT e.id, e.title, e.date 
                           FROM events e 
                           JOIN event_registrations r ON e.id = r.event_id 
                           WHERE r.volunteer_id = " . $_SESSION['user_id'] . " 
                           AND r.status = 'Approved' 
                           ORDER BY e.date DESC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $volunteer_id = $_SESSION['user_id'];
    $event_id = !empty($_POST['event_id']) ? intval($_POST['event_id']) : "NULL";
    $event_type = $conn->real_escape_string($_POST['event_type']); // e.g., "Field Work" if no event selected
    $date = $_POST['date'];
    $duration = floatval($_POST['duration']);
    $location = $conn->real_escape_string($_POST['location']);
    $description = $conn->real_escape_string($_POST['description']);
    
    // Check for duplicates
    $check = $conn->query("SELECT id FROM activity_reports WHERE volunteer_id=$volunteer_id AND date='$date' AND (event_id=$event_id OR description LIKE '$description')");
    
    if ($check->num_rows > 0) {
        $error = "You have already submitted a report for this date and event.";
    } else {
        // Handle Photo Upload
        $photo_path = NULL;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/';
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('report_', true) . '.' . $ext;
            $target = $upload_dir . $filename;
            
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
                $photo_path = 'uploads/' . $filename;
            }
        }
        
        $sql = "INSERT INTO activity_reports (volunteer_id, event_id, event_type, date, duration, location, description, photo) 
                VALUES ($volunteer_id, $event_id, '$event_type', '$date', $duration, '$location', '$description', " . ($photo_path ? "'$photo_path'" : "NULL") . ")";
        
        if ($conn->query($sql)) {
            $msg = "Activity report submitted successfully! Status: Pending.";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>

<div class="container">
    <h2>Submit Activity Report</h2>
    
    <?php if ($msg): ?>
        <div style="background: #e8f5e9; color: green; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div style="background: #ffebee; color: red; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="auth-card" style="max-width: 600px; margin: 0 auto; text-align: left;">
        <form method="POST" action="" enctype="multipart/form-data">
            
            <div class="form-group">
                <label>Select Approved Event (Only joined events appear here)</label>
                <select name="event_id" class="form-control">
                    <option value="">-- Select Event --</option>
                    <?php while($evt = $events_res->fetch_assoc()): ?>
                        <option value="<?php echo $evt['id']; ?>"><?php echo htmlspecialchars($evt['title']) . " (" . $evt['date'] . ")"; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Activity Type / Title (If not selecting an event)</label>
                <input type="text" name="event_type" class="form-control" placeholder="e.g. Teaching at local school">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Duration (Hours)</label>
                    <input type="number" step="0.5" name="duration" class="form-control" placeholder="0.0" required>
                </div>
            </div>

            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Description (What did you do?)</label>
                <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>

            <div class="form-group">
                <label>Upload Photo (Optional)</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>
            
            <button type="submit" class="btn btn-block">Submit Report</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
