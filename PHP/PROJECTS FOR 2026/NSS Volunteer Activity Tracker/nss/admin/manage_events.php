<?php
require_once '../includes/db.php';
include '../includes/header.php';
include '../includes/auth_check.php';
checkAuth('admin');

$msg = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM events WHERE id=$id");
    $msg = "Event deleted successfully.";
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $desc = $conn->real_escape_string($_POST['description']);
    $date = $_POST['date'];
    $location = $conn->real_escape_string($_POST['location']);

    // Check if it's edit or add
    if (isset($_POST['event_id']) && !empty($_POST['event_id'])) {
        $id = intval($_POST['event_id']);
        $sql = "UPDATE events SET title='$title', description='$desc', date='$date', location='$location' WHERE id=$id";
        $conn->query($sql);
        $msg = "Event updated successfully.";
    } else {
        $sql = "INSERT INTO events (title, description, date, location) VALUES ('$title', '$desc', '$date', '$location')";
        $conn->query($sql);
        $msg = "Event created successfully.";
    }
}

$events = $conn->query("SELECT * FROM events ORDER BY date DESC");
?>

<div class="container">
    <div class="flex justify-between align-center mb-2 mt-1">
        <h2>Manage Events & Notices</h2>
    </div>

    <?php if ($msg): ?>
        <div style="background: #e8f5e9; color: green; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <!-- Add Event Form -->
    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 30px;">
        <h3 class="mb-1">Create / Edit Event</h3>
        <form method="POST" action="">
            <input type="hidden" name="event_id" id="event_id">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Event Title</label>
                    <input type="text" name="title" id="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date" id="date" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" id="location" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Description (Notices can be posted here)</label>
                <textarea name="description" id="description" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn">Save Event</button>
            <button type="button" onclick="resetForm()" class="btn btn-secondary">Clear</button>
        </form>
    </div>

    <!-- Events List -->
    <h3>Existing Events</h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Title</th>
                    <th>Location</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $events->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                    <td><?php echo htmlspecialchars(substr($row['description'], 0, 50)) . '...'; ?></td>
                    <td>
                        <button onclick='editEvent(<?php echo json_encode($row); ?>)' class="btn btn-sm btn-secondary">Edit</button>
                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function editEvent(data) {
    document.getElementById('event_id').value = data.id;
    document.getElementById('title').value = data.title;
    document.getElementById('date').value = data.date;
    document.getElementById('location').value = data.location;
    document.getElementById('description').value = data.description;
    window.scrollTo(0,0);
}

function resetForm() {
    document.getElementById('event_id').value = '';
    document.getElementById('title').value = '';
    document.getElementById('date').value = '';
    document.getElementById('location').value = '';
    document.getElementById('description').value = '';
}
</script>

<?php include '../includes/footer.php'; ?>
