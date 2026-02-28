<?php
include 'config.php'; // Include your database connection file

if (isset($_GET['id'])) {
    $id = (int)$_GET['id']; // Get the movie ID from the URL

    // Fetch the current movie details
    $query = "SELECT * FROM movies WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $movie = mysqli_fetch_assoc($result);

    if (!$movie) {
        echo "<div class='alert alert-danger'>Movie not found.</div>";
        exit();
    }

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $duration = (int)$_POST['duration'];
        $airing_from = $_POST['airing_from'];

        // Update the movie details
        $update_query = "UPDATE movies SET title = ?, description = ?, duration = ?, airing_from = ? WHERE id = ?";
        $update_stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($update_stmt, 'ssisi', $title, $description, $duration, $airing_from, $id);

        if (mysqli_stmt_execute($update_stmt)) {
            header('Location: admin_dashboard.php?message=Movie updated successfully'); // Redirect with success message
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<?php include 'header.php'; ?>
<div class="container mt-5">
    <h2 class="mb-4 text-center">Edit Movie</h2>
    <form method="POST" action="">
        <div class="mb-3">
            <label for="title" class="form-label">Title:</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($movie['title'], ENT_QUOTES) ?>" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description:</label>
            <textarea name="description" class="form-control" required><?= htmlspecialchars($movie['description'], ENT_QUOTES) ?></textarea>
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label">Duration (in minutes):</label>
            <input type="number" name="duration" class="form-control" value="<?= htmlspecialchars($movie['duration'], ENT_QUOTES) ?>" required>
        </div>

        <div class="mb-3">
            <label for="airing_from" class="form-label">Airing From:</label>
            <input type="datetime-local" name="airing_from" class="form-control" value="<?= htmlspecialchars($movie['airing_from'], ENT_QUOTES) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Movie</button>
        <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<!-- Include Bootstrap JS if not already included in your header -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<?php include 'footer.php'; ?>