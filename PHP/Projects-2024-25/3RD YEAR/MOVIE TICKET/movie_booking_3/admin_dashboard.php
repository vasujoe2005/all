<?php
include 'header.php';
include 'config.php'; // Include your database connection file

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php'); // Redirect to login if not an admin
    exit();
}

// Fetch all movies
$movies_query = "SELECT * FROM movies";
$movies_result = mysqli_query($conn, $movies_query);
?>

<div class="container mt-5">
    <h2 class="mb-4">Admin Dashboard</h2>

    <h3>Manage Movies</h3>
    <form action="add_movie.php" method="POST" enctype="multipart/form-data"> <!-- Add enctype for file upload -->
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Duration (in minutes)</label>
            <input type="number" name="duration" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Airing From</label>
            <input type="datetime-local" name="airing_from" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Movie Image</label>
            <input type="file" name="image" class="form-control" accept="image/*" required> <!-- File input for image -->
        </div>
        <button type="submit" class="btn btn-primary">Add Movie</button>
    </form>

    <h3 class="mt-5">Current Movies</h3>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Airing From</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($movie = mysqli_fetch_assoc($movies_result)): ?>
                <tr>
                    <td><?php echo $movie['id']; ?></td>
                    <td><?php echo htmlspecialchars($movie['title']); ?></td>
                    <td><?php echo htmlspecialchars($movie['description']); ?></td>
                    <td><?php echo htmlspecialchars($movie['status']); ?></td>
                    <td><?php echo $movie['airing_from'] ? date('Y-m-d H:i', strtotime($movie['airing_from'])) : 'N/A'; ?></td>
                    <td>
                        <a href="edit_movie.php?id=<?php echo $movie['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete_movie.php?id=<?php echo $movie['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>